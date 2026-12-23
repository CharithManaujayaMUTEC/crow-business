@php($package = $offer->packageConfig())
<!DOCTYPE html>
<html>
<body style="margin:0;padding:0;background:#0b1f17;font-family:Arial,Helvetica,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#0b1f17;padding:28px 12px;">
<tr><td align="center">
  <table width="560" cellpadding="0" cellspacing="0" style="max-width:560px;background:#12392b;border-radius:18px;overflow:hidden;border:1px solid #2c6b50;">
    <tr><td style="padding:34px 32px 8px;text-align:center;color:#fff;">
      <div style="font-size:42px;line-height:1;">🎄✨</div>
      <h1 style="margin:14px 0 6px;font-size:26px;color:#fff;">Your website, dressed for Christmas</h1>
      <p style="margin:0;color:#b9d8c8;font-size:15px;">Hi {{ $offer->customer->company_name ?: $offer->customer->name }}, we prepared a live preview just for you.</p>
    </td></tr>
    @if($offer->message)
    <tr><td style="padding:12px 32px 0;color:#e8f5ee;font-size:14px;line-height:1.6;text-align:center;">{{ $offer->message }}</td></tr>
    @endif
    <tr><td style="padding:22px 32px;text-align:center;">
      <div style="display:inline-block;background:#0b1f17;border:1px solid #2c6b50;border-radius:14px;padding:14px 22px;color:#fff;">
        <div style="font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#f5c518;">{{ $offer->customerChooses() ? 'Choose your package' : $package['name'].' package' }}</div>
        <div style="font-size:26px;font-weight:bold;margin-top:4px;">{{ $offer->customerChooses() ? 'From ' : '' }}LKR {{ number_format($offer->displayPrice(), 2) }}</div>
        <div style="font-size:13px;color:#b9d8c8;margin-top:2px;">{{ $package['tagline'] }}</div>
      </div>
    </td></tr>
    <tr><td align="center" style="padding:0 32px 30px;">
      <a href="{{ $offer->publicUrl() }}" style="display:inline-block;background:#d62828;color:#fff;text-decoration:none;font-weight:bold;font-size:16px;padding:14px 30px;border-radius:999px;">See my decorated website →</a>
      <p style="margin:18px 0 0;color:#8fb8a3;font-size:12px;">Opens a private preview with snow, lights and more. Nothing is changed on your site until you say yes.</p>
    </td></tr>
    <tr><td style="padding:16px 32px 26px;text-align:center;color:#6f9a86;font-size:12px;border-top:1px solid #2c6b50;">Crow.lk · Merry Christmas! 🎅</td></tr>
  </table>
</td></tr>
</table>
</body>
</html>
