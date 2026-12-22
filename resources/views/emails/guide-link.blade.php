<!DOCTYPE html>
<html lang="en">
<body style="font-family:Arial,sans-serif;background:#f4f6f9;margin:0;padding:20px;color:#1e293b;font-size:14px;line-height:1.6">
<div style="max-width:620px;margin:0 auto;background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden">
    <div style="background:#1a2744;color:#fff;padding:20px 32px;font-size:18px;font-weight:bold">Irish Laundry Systems</div>
    <div style="padding:28px 32px">
        <p style="margin:0 0 16px">Hello {{ $lead->name }},</p>
        <p style="margin:0 0 20px">Here is the guide you requested: <strong>{{ $post->title }}</strong>.</p>
        <p style="margin:0 0 20px"><a href="{{ $link }}" style="display:inline-block;background:#148af4;color:#fff;text-decoration:none;padding:12px 24px;border-radius:6px;font-weight:bold">Download the PDF</a></p>
        <p style="margin:0 0 20px;color:#64748b;font-size:12px">This link works for 30 days.</p>
        <p style="margin:0">Questions about your laundry? Call +353 1 491 0402 or write to <a href="mailto:contact@irishlaundrysystems.com" style="color:#148af4">contact@irishlaundrysystems.com</a>.</p>
    </div>
</div>
</body>
</html>
