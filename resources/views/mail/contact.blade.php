<!doctype html>
<html lang="en">
<body style="margin:0;padding:24px;background:#f4f4f7;font-family:-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;color:#1f2330;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:10px;">
    <tr><td style="padding:28px;">
      <p style="margin:0 0 16px;font-size:16px;"><strong>{{ $m->name }}</strong> sent you a message through your portfolio's contact form.</p>
      <p style="margin:0 0 4px;font-size:14px;color:#5b6070;">From: {{ $m->name }} &lt;{{ $m->email }}&gt;</p>
      <p style="margin:0 0 16px;font-size:14px;color:#5b6070;">Subject: {{ $m->subject ?: '—' }}</p>
      <div style="padding:16px;background:#f7f7fa;border-radius:8px;font-size:15px;line-height:1.5;white-space:pre-wrap;">{{ $m->message }}</div>
      <p style="margin:20px 0 0;font-size:14px;color:#5b6070;">Reply to this email to answer {{ $m->name }} directly.</p>
      <p style="margin:20px 0 0;"><a href="{{ $url }}" style="display:inline-block;padding:10px 18px;background:#5b3df5;color:#ffffff;border-radius:8px;text-decoration:none;font-size:14px;">View in your dashboard</a></p>
    </td></tr>
  </table>
</body>
</html>
