<!DOCTYPE html>
<html lang="en">
<body style="font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:20px;color:#1e293b;font-size:14px;line-height:1.6">
<div style="max-width:620px;margin:0 auto;background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden">
    <div style="background:#1a2744;color:#fff;padding:20px 32px;font-size:18px;font-weight:bold">{{ $lead->type === 'download' ? 'Guide requested on the website' : 'New newsletter sign-up' }}</div>
    <div style="padding:28px 32px">
        @foreach (array_filter([
            'Resource' => $lead->resource_title,
            'Name' => $lead->name,
            'Company' => $lead->company,
            'Email' => $lead->email,
            'Marketing emails' => $lead->marketing_consent ? 'Yes, agreed' : 'No',
            'Page' => $lead->page_source,
            'Campaign' => implode(' / ', array_filter([$lead->utm_source, $lead->utm_medium, $lead->utm_campaign, $lead->utm_content, $lead->utm_term])),
        ]) as $label => $value)
        <p style="margin:0 0 8px"><strong style="color:#64748b">{{ $label }}:</strong> {{ $value }}</p>
        @endforeach
        <p style="margin:20px 0 0;color:#64748b;font-size:12px">The full list is in the website admin, under Downloads &amp; Newsletter.</p>
    </div>
</div>
</body>
</html>
