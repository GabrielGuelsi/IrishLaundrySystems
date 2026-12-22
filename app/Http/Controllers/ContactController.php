<?php

namespace App\Http\Controllers;

use App\Mail\ContactRequest;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /** page_source of the R+vive page, whose form only asks for name, company (optional), email and message. */
    public const RVIVE = 'R+vive information';

    public function submit(Request $request)
    {
        // Only successful sends count, so visitors fixing validation errors are never blocked.
        $limiterKey = 'contact-submit:'.$request->ip();

        if (RateLimiter::tooManyAttempts($limiterKey, 5)) {
            $minutes = (int) ceil(RateLimiter::availableIn($limiterKey) / 60);

            return back()
                ->withInput($request->except('photos'))
                ->withErrors(['rate_limit' => "Too many requests from this connection. Please try again in {$minutes} minutes or call us on +353 1 491 0402."]);
        }

        // Checked on a copy, so after an error the form gets back exactly what the visitor typed.
        $validated = Validator::make(array_merge($request->all(), $this->fillMissingFields($request)), [
            'name'          => 'required|string|max:255',
            'company'       => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'phone'         => 'required|string|max:50',
            'location'      => 'required|string|max:255',
            'sector'        => 'required|string|in:healthcare,hospitality,care,commercial,other',
            'equipment'     => 'nullable|string|max:500',
            'equipment_brand' => 'nullable|string|max:120',
            'machine_type'    => 'nullable|string|max:120',
            'model_number'    => 'nullable|string|max:120',
            'serial_number'   => 'nullable|string|max:120',
            'part_required'   => 'nullable|string|max:255',
            'request_type'  => 'required|string|in:contract,rental,breakdown,parts,equipment_quote,other',
            'urgency'       => 'required|string|in:today,24_48h,this_week,planning',
            'message'           => ($request->input('page_source') === self::RVIVE ? 'required' : 'nullable').'|string|max:2000',
            'gdpr_consent'      => 'required|accepted',
            'marketing_consent' => 'nullable|boolean',
            'utm_source'    => 'nullable|string|max:100',
            'utm_medium'    => 'nullable|string|max:100',
            'utm_campaign'  => 'nullable|string|max:100',
            'utm_content'   => 'nullable|string|max:100',
            'utm_term'      => 'nullable|string|max:100',
            'page_source'   => 'nullable|string|max:255',
            'photos'        => 'nullable|array|max:5',
            'photos.*'      => 'image|mimes:jpeg,jpg,png,webp|max:8192',
        ])->validate();

        // Uploaded photos are emailed as attachments, not stored on the submission row.
        $photos  = $request->file('photos', []);
        $rowData = collect($validated)->except('photos')->all();

        // Persist to database
        ContactSubmission::create($rowData);

        // Send email notification (with any uploaded photos attached)
        // The enquiry is already saved: a mail problem is logged, not shown to the visitor.
        rescue(fn () => Mail::to(config('mail.to_address', 'contact@irishlaundrysystems.com'))
            ->send(new ContactRequest($rowData, $photos)));

        RateLimiter::hit($limiterKey, 3600);

        return back()
            ->with('success', "Thank you — we've received your request. We'll review the details and respond with the next best step. We aim to respond within 24 hours (subject to location).")
            // Read once by layouts.app to send the GA4 generate_lead event for a confirmed send.
            ->with('lead', ['request_type' => $validated['request_type'], 'sector' => $validated['sector']]);
    }

    /**
     * The Repairs and Services forms ask for less than the rules require and word the urgency their own
     * way ("Urgent — …"). Fills the standard fields they leave out, so a complete form is unaffected,
     * and adds the answers that have no column of their own to the message.
     */
    private function fillMissingFields(Request $request): array
    {
        $filled = fn (string $key) => trim((string) $request->input($key, '')) !== '';
        $map = [];

        foreach (['company' => 'Not specified', 'location' => 'Not specified', 'sector' => 'other'] as $field => $default) {
            if (! $filled($field)) {
                $map[$field] = $default;
            }
        }
        // The R+vive and product page forms have no phone field.
        if (! $request->has('phone')) {
            $map['phone'] = 'Not requested';
        }
        if (! $filled('equipment') && ($filled('equipment_type') || $filled('equipment_model'))) {
            $map['equipment'] = trim($request->input('equipment_type', '').' '.$request->input('equipment_model', ''));
        }
        if (! $filled('request_type')) {
            $map['request_type'] = 'other';
        }

        $urgency = (string) $request->input('urgency', '');
        if (! in_array($urgency, ['today', '24_48h', 'this_week', 'planning'], true)) {
            $map['urgency'] = match (true) {
                str_starts_with($urgency, 'Urgent') => 'today',
                str_starts_with($urgency, 'High') => '24_48h',
                str_starts_with($urgency, 'Normal') => 'this_week',
                default => 'planning',
            };
        }

        // Answers that have no column of their own go into the message, so they reach the email.
        $extra = array_filter([
            'Fault details' => $request->input('fault_details'),
            'Equipment out of use' => $request->input('out_of_use'),
            'Urgency' => isset($map['urgency']) ? $urgency : null,
            'Recent service history' => $request->input('service_history'),
            'Preferred contact' => $request->input('preferred_contact'),
            'Number of sites' => $request->input('site_count'),
            'Help needed with' => $request->input('help_with'),
            'Looked at before' => $request->input('looked_before'),
            'Machine currently working' => $request->input('machine_working'),
            'Current issue or maintenance need' => $request->input('issue'),
            'Current laundry setup' => $request->input('current_setup'),
            'Considering' => $request->input('rental_intent'),
        ], fn ($v) => is_string($v) && trim($v) !== '');
        if ($extra) {
            // Choice values such as "parts_or_repair" read as "Parts or repair"; typed text is kept as written.
            $readable = fn ($v) => preg_match('/^[a-z0-9_]+$/', trim($v)) ? ucfirst(str_replace('_', ' ', trim($v))) : trim($v);
            $lines = array_map(fn ($k, $v) => "{$k}: ".$readable($v), array_keys($extra), $extra);
            $map['message'] = mb_substr(trim(implode("\n", $lines)."\n\n".$request->input('message', '')), 0, 2000);
        }

        return $map;
    }
}
