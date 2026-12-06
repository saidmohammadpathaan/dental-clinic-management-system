<article class="settings-card backup-card" data-settings-card="backup" hidden>
    <div class="settings-card-head">
        <span class="settings-icon"><svg viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5m-16 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/></svg></span>
        <div><h2>{{ __('backups.title') }}</h2><p>{{ __('backups.description') }}</p></div>
    </div>
    <div class="settings-form">
        @if(session('backup_error'))<p class="settings-errors" role="alert">{{ session('backup_error') }}</p>@endif
        <p class="backup-scope-note">{{ __('backups.full_scope') }}</p>
        <div class="backup-status-grid">
            <div><span>{{ __('backups.backup_type') }}</span><strong>{{ __('backups.full_system') }}</strong></div>
            <div><span>{{ __('backups.protection') }}</span><strong>{{ __('backups.encrypted_local') }}</strong></div>
            <div><span>{{ __('backups.last_success') }}</span><strong>{{ $lastSuccessfulBackup?->completed_at?->setTimezone(config('app.timezone'))->format('Y-m-d H:i') ?? __('backups.never') }}</strong></div>
            <div><span>{{ __('backups.next_scheduled') }}</span><strong>{{ $automaticBackupsEnabled ? $nextBackupAt->format('Y-m-d H:i') : __('backups.disabled') }}</strong></div>
        </div>

        <form method="post" action="{{ route('settings.backups.store') }}" class="backup-action-form">
            @csrf
            <button class="settings-save" type="submit">{{ __('backups.back_up_now') }}</button>
        </form>

        <form method="post" action="{{ route('settings.backups.restore.preview') }}" class="backup-action-form" enctype="multipart/form-data">
            @csrf
            <label for="restoreArchive">{{ __('backups.restore_upload') }}</label>
            <input class="settings-control" id="restoreArchive" name="archive" type="file" accept=".scbak,application/octet-stream" required>
            <button class="settings-save backup-secondary-button" type="submit">{{ __('backups.restore_review') }}</button>
        </form>

        <form method="post" action="{{ route('settings.backups.schedule') }}" class="backup-schedule-form">
            @csrf
            <div class="toggle-row">
                <span class="toggle-copy"><strong>{{ __('backups.automatic') }}</strong><span>{{ __('backups.automatic_help') }}</span></span>
                <label class="switch"><input type="checkbox" name="automatic_enabled" value="1" @checked($automaticBackupsEnabled) aria-label="{{ __('backups.automatic') }}"><span class="switch-track"></span></label>
            </div>
            <div class="settings-field backup-time-field">
                <label for="monthlyBackupTime">{{ __('backups.monthly_time') }}</label>
                <input class="settings-control" id="monthlyBackupTime" name="monthly_time" type="time" value="{{ $monthlyBackupTime }}" required>
            </div>
            <p class="backup-period-note">{{ __('backups.monthly_period') }}</p>
            <button class="settings-save backup-secondary-button" type="submit">{{ __('backups.save_schedule') }}</button>
        </form>

        <div class="backup-recent-head"><strong>{{ __('backups.recent_successful') }}</strong><a href="{{ route('settings.backups.index') }}">{{ __('backups.view_all') }}</a></div>
        @forelse($recentBackups as $backup)
            <div class="backup-record">
                <div class="backup-record-main">
                    <strong>{{ $backup->period_label ? __('backups.monthly_full', ['period' => $backup->period_label]) : __('backups.manual_full') }}</strong>
                    <span>{{ __('backups.statuses.'.$backup->status) }} · {{ $backup->completed_at?->setTimezone(config('app.timezone'))->format('Y-m-d H:i') }} · {{ number_format(($backup->file_size ?? 0) / 1048576, 2) }} {{ __('backups.megabytes') }}</span>
                    <code title="{{ $backup->file_path }}">{{ $backup->file_path }}</code>
                </div>
                <a class="backup-download" href="{{ route('settings.backups.download', $backup) }}">{{ __('backups.download') }}</a>
            </div>
        @empty
            <p class="backup-empty">{{ __('backups.empty') }}</p>
        @endforelse
        <p class="backup-storage-note">{{ __('backups.local_only') }}</p>
    </div>
</article>
