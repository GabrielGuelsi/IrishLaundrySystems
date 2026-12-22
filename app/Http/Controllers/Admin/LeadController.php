<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;

/** Admin → Downloads & Newsletter: who asked for a guide or signed up, with a CSV export. */
class LeadController extends Controller
{
    private const CSV = [
        'type', 'email', 'name', 'company', 'resource_title', 'resource_slug', 'gdpr_consent', 'marketing_consent', 'consent_text',
        'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'page_source', 'created_at',
    ];

    public function index(Request $request)
    {
        $type = $this->type($request);
        $leads = $this->query($type)->paginate(50)->withQueryString();

        return view('admin.leads.index', compact('leads', 'type'));
    }

    public function export(Request $request)
    {
        $type = $this->type($request);

        return response()->streamDownload(function () use ($type) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // so Excel reads accents
            fputcsv($out, self::CSV, escape: '');
            foreach ($this->query($type)->lazy() as $lead) {
                fputcsv($out, array_map(function ($field) use ($lead) {
                    $value = $lead->$field;
                    $value = is_bool($value) ? ($value ? 'yes' : 'no') : (string) $value;

                    // Typed by visitors: a cell starting like a formula must not run in Excel.
                    return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
                }, self::CSV), escape: '');
            }
            fclose($out);
        }, 'ils-'.($type ?? 'leads').'-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return back()->with('success', $lead->email.' removed from the list.');
    }

    private function type(Request $request): ?string
    {
        return array_key_exists((string) $request->query('type'), Lead::TYPES) ? $request->query('type') : null;
    }

    private function query(?string $type)
    {
        return Lead::query()->when($type, fn ($q) => $q->where('type', $type))->orderByDesc('id');
    }
}
