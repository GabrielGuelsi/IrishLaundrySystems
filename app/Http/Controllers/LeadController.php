<?php

namespace App\Http\Controllers;

use App\Mail\GuideLink;
use App\Mail\NewLead;
use App\Models\Lead;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;

/** The forms before a guide download and for the newsletter (the ones used while no HubSpot form is set). */
class LeadController extends Controller
{
    public function download(Request $request, string $slug): RedirectResponse
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        abort_unless($post->asks_details, 404);

        return $this->handle($request, 'download', $post->url.'#download', [
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'marketing_consent' => 'nullable|boolean',
        ], $post);
    }

    public function newsletter(Request $request): RedirectResponse
    {
        return $this->handle($request, 'newsletter', route('resources').'#newsletter', [
            'marketing_consent' => 'required|accepted',
        ]);
    }

    private function handle(Request $request, string $type, string $back, array $rules, ?Post $post = null): RedirectResponse
    {
        // "website" is hidden from people; only robots fill it in. They get the same answer, and nothing is saved.
        if ($request->filled('website')) {
            return redirect($back)->with($type.'_done', true);
        }

        // An own error bag, so the other forms of the page do not show these errors.
        $fail = fn ($errors) => redirect($back)->withErrors($errors, $type)->withInput($request->except(['gdpr_consent', 'marketing_consent']));

        $limiter = 'lead-submit:'.$request->ip();
        if (RateLimiter::tooManyAttempts($limiter, 10)) {
            return $fail(['rate_limit' => 'Too many requests from this connection. Please try again later or call us on +353 1 491 0402.']);
        }

        $validator = Validator::make($request->all(), $rules + [
            'email' => 'required|email|max:255',
            'gdpr_consent' => 'required|accepted',
            'page_source' => 'nullable|string|max:255',
        ] + array_fill_keys(['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'], 'nullable|string|max:100'), [
            'gdpr_consent.*' => 'Please confirm you agree to the Privacy Policy.',
            'marketing_consent.*' => 'Please confirm you would like to receive our updates.',
        ]);
        if ($validator->fails()) {
            return $fail($validator);
        }
        RateLimiter::hit($limiter, 3600);

        $marketing = $request->boolean('marketing_consent');
        $data = ['marketing_consent' => $marketing, 'consent_text' => $marketing ? Lead::MARKETING_TEXT : null]
            + $validator->validated()
            + ['type' => $type, 'resource_title' => $post?->title, 'resource_slug' => $post?->slug];

        // Signing up twice keeps one row; each guide request is a row of its own.
        $lead = $type === 'newsletter'
            ? Lead::updateOrCreate(['type' => $type, 'email' => mb_strtolower($data['email'])], ['email' => mb_strtolower($data['email'])] + $data)
            : Lead::create($data);

        // The request is already saved: a mail problem is logged, not shown to the visitor.
        if ($type === 'download' || $lead->wasRecentlyCreated) {
            rescue(fn () => Mail::to(config('mail.to_address', 'contact@irishlaundrysystems.com'))->send(new NewLead($lead)));
        }
        if ($post) {
            rescue(fn () => Mail::to($lead->email)->send(new GuideLink($lead, $post)));
        }

        return redirect($back)
            ->with($type.'_done', $post ? $post->signedDownloadUrl() : true)
            // Read once by layouts.app to send the GA4 generate_lead event.
            ->with('lead', ['request_type' => $type === 'download' ? 'resource_download' : 'newsletter', 'sector' => null, 'resource' => $post?->title]);
    }
}
