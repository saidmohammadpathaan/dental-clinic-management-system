<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ps', 'fa'], true) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Activate SmileCare</title>
    <style>
        :root{font-family:Arial,sans-serif;color:#183452;background:#f3f7fb}*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px}.card{width:min(560px,100%);background:#fff;border:1px solid #e0e8f0;border-radius:18px;box-shadow:0 18px 50px #17355314;padding:36px}.brand{color:#0879f9;font-size:14px;font-weight:700;letter-spacing:.12em;text-transform:uppercase}h1{margin:10px 0 8px;font-size:28px}p{line-height:1.55;color:#62778d}.badge{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border-radius:99px;background:#eef5fc;color:#385673;font-size:13px}.dot{width:8px;height:8px;border-radius:50%;background:#e79b29}.dot.online{background:#26a269}.idbox{margin:22px 0;padding:16px;border:1px solid #dfe8f0;border-radius:10px;background:#f8fbfd}.label{font-size:12px;color:#708398;text-transform:uppercase;letter-spacing:.08em}.idrow{display:flex;align-items:center;gap:10px;margin-top:8px}.id{font-family:Consolas,monospace;font-size:14px;overflow-wrap:anywhere;color:#183452;flex:1}.small-button,.primary{border:0;border-radius:8px;padding:11px 14px;cursor:pointer;font-weight:700}.small-button{background:#eaf3fb;color:#1768b1}.primary{width:100%;background:#0879f9;color:white;font-size:15px;margin-top:14px}.primary:disabled{opacity:.5;cursor:not-allowed}.notice{margin:14px 0;padding:12px 14px;border-radius:9px;background:#e9f7ef;color:#17643b}.error{margin:14px 0;padding:12px 14px;border-radius:9px;background:#fff0f0;color:#a53039}.info{margin:14px 0;padding:12px 14px;border-radius:9px;background:#edf5ff;color:#285f99}.contact{display:flex;flex-wrap:wrap;gap:10px;margin-top:20px}.contact a{color:#1768b1;text-decoration:none;border:1px solid #dbe7f0;border-radius:8px;padding:10px 12px;font-size:14px}.privacy{font-size:12px;margin-top:20px;color:#8091a3}.footer{font-size:12px;text-align:center;margin-top:24px;color:#92a0ae}
    </style>
</head>
<body>
<main class="card">
    <div class="brand">SmileCare Dental Clinic</div>
    <h1>Activate SmileCare</h1>
    <p>This installation must be approved before you can sign in or use clinic features. After activation, SmileCare works offline during its signed license period.</p>
    <div class="badge"><span class="dot {{ $context['online'] === true ? 'online' : '' }}"></span>Activation service: {{ $context['online'] === true ? 'Connected' : ($context['online'] === false ? 'Unavailable' : 'Not checked') }}</div>
    <p class="privacy">Runtime: {{ $runtime === 'electron' ? 'Electron desktop' : 'Browser / web development' }}. Device identity is checked by the Windows PHP application host; browser JavaScript does not provide the device fingerprint.</p>
    <div class="info" role="status">Device identity: {{ $context['fingerprintStatus'] }}. Activation request: {{ $context['deviceRequestId'] ? 'Pending approval' : 'Not submitted' }}.</div>
    @if ($context['online'] === false)<p class="error" role="alert">{{ $context['serviceMessage'] }}</p>@elseif ($context['online'] === null)<p class="info" role="status">{{ $context['serviceMessage'] }}</p>@endif

    @if ($context['state'] === 'expired') <div class="info" role="status">This license has expired. Contact SmileCare support to renew it.</div> @endif
    @if ($context['state'] === 'revoked') <div class="error" role="alert">This license has been revoked. Contact SmileCare support.</div> @endif
    @if ($context['state'] === 'device_mismatch') <div class="error" role="alert">This license is registered to another computer. Contact SmileCare support for a device reset.</div> @endif
    @if ($context['state'] === 'invalid') <div class="error" role="alert">The local license could not be verified. Contact SmileCare support.</div> @endif

    @if (session('success')) <div class="notice" role="status">{{ session('success') }}</div> @endif
    @if (session('info')) <div class="info" role="status">{{ session('info') }}</div> @endif
    @if ($errors->has('activation')) <div class="error" role="alert">{{ $errors->first('activation') }}</div> @endif

    <div class="idbox">
        <div class="label">Installation ID</div>
        <div class="idrow"><span class="id" id="installation-id">{{ $context['installationId'] }}</span><button class="small-button" type="button" data-copy="installation-id">Copy</button></div>
    </div>

    @if ($context['deviceRequestId'])
        <div class="idbox">
            <div class="label">Device Request ID</div>
            <div class="idrow"><span class="id" id="device-request-id">{{ $context['deviceRequestId'] }}</span><button class="small-button" type="button" data-copy="device-request-id">Copy</button></div>
        </div>
        <p>Your request has been sent. Contact SmileCare support, then check for approval.</p>
        <form method="post" action="{{ route('license.activate.poll') }}">@csrf<button class="primary" type="submit">Check Activation Status</button></form>
    @else
        <form method="post" action="{{ route('license.activate.request') }}">@csrf<button class="primary" type="submit" @disabled(! $context['fingerprintAvailable'])>Request Activation</button></form>
        @unless ($context['fingerprintAvailable'])<p class="error" role="alert">Device identity is unavailable: {{ $context['fingerprintError'] }} Activation requires the secure Windows device identifiers; this check will not fall back to a browser-generated value.</p>@endunless
    @endif

    @php
        $message = "Hello, I would like to activate SmileCare Dental Clinic.\n\nInstallation ID: {$context['installationId']}\nDevice Request ID: ".($context['deviceRequestId'] ?? 'Not submitted yet')."\nSmileCare Version: {$version}";
        $whatsAppUrl = 'https://wa.me/'.($contact['whatsapp_digits'] ?? '').'?text='.rawurlencode($message);
    @endphp
    <nav class="contact" aria-label="SmileCare support">
        <a href="{{ $whatsAppUrl }}" target="_blank" rel="noopener">WhatsApp {{ $contact['whatsapp'] }}</a>
        <a href="tel:{{ preg_replace('/[^+0-9]/', '', $contact['phone']) }}">Call {{ $contact['phone'] }}</a>
        <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>
    </nav>

    <p class="privacy">Only the installation ID, app version, product ID, and one-way device fingerprint are sent for licensing. Patient data, SQLite records, uploads, and backups are not transmitted.</p>
    <div class="footer">SmileCare v{{ $version }}</div>
</main>
<script>
document.querySelectorAll('[data-copy]').forEach(button => button.addEventListener('click', async () => {
    const text = document.getElementById(button.dataset.copy)?.textContent?.trim();
    if (!text) return;
    try { await navigator.clipboard.writeText(text); button.textContent = 'Copied'; }
    catch (_) { window.prompt('Copy this ID', text); }
}));
</script>
</body>
</html>
