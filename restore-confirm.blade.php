<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ps', 'fa'], true) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('backups.restore_review') }} · {{ __('ui.settings.title') }}</title>
    @include('layouts.dashboard-styles')
    <style>.restore-review{max-width:760px;margin:0 auto;color:#183452}.restore-review section{padding:20px;border:1px solid #e3ebf3;border-radius:10px;background:#fff}.restore-review h1{font-size:23px}.restore-review .warning{padding:12px;border:1px solid #f2d4a0;border-radius:7px;background:#fff9eb;color:#76531d}.restore-review dl{display:grid;grid-template-columns:1fr 2fr;gap:10px;font-size:13px}.restore-review button,.restore-review a{display:inline-flex;margin-top:16px;padding:10px 14px;border:0;border-radius:6px;background:#0873ed;color:white;text-decoration:none;cursor:pointer}.restore-review input[type=checkbox]{margin-inline-end:8px}</style>
</head>
<body>
@include('layouts.dashboard-shell-start')
<div class="sc-content"><main class="restore-review"><section>
    <h1>{{ __('backups.restore_review') }}</h1>
    <p class="warning">{{ __('backups.restore_warning') }}</p>
    <dl>
        <dt>{{ __('backups.restore_source') }}</dt><dd>{{ $restore['source'] }}</dd>
        <dt>{{ __('backups.period_type') }}</dt><dd>{{ $restore['manifest']['period'] ? __('backups.monthly_full', ['period' => $restore['manifest']['period']]) : __('backups.manual_full') }}</dd>
        <dt>{{ __('backups.restore_created') }}</dt><dd>{{ $restore['manifest']['created_at_utc'] }}</dd>
        <dt>{{ __('backups.restore_files') }}</dt><dd>{{ number_format($restore['manifest']['upload_file_count']) }} · {{ number_format($restore['manifest']['upload_bytes']) }} bytes</dd>
        <dt>{{ __('backups.restore_database') }}</dt><dd>{{ __('backups.restore_verified') }}</dd>
    </dl>
    <form method="post" action="{{ route('settings.backups.restore.apply') }}" id="restoreForm">
        @csrf<input type="hidden" name="restore_token" value="{{ $restore['token'] }}">
        <label><input type="checkbox" name="confirm_restore" value="1" required>{{ __('backups.restore_confirm') }}</label><br>
        <button type="submit" id="restoreSubmit">{{ __('backups.restore_apply') }}</button>
        <a href="{{ route('settings.backups.index') }}">{{ __('backups.restore_cancel') }}</a>
        <p id="restoreProgress" role="status" hidden>{{ __('backups.restore_progress') }}</p>
    </form>
</section></main></div>
<script>document.getElementById('restoreForm').addEventListener('submit',function(){document.getElementById('restoreSubmit').disabled=true;document.getElementById('restoreProgress').hidden=false;});</script>
</body></html>
