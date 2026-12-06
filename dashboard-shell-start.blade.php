<div class="sc-app">

    {{-- =========================================================
         SIDEBAR
         ========================================================= --}}
    <aside class="sc-sidebar" id="scSidebar">

        @if($clinicBranding['logo_visible'] || $clinicBranding['name_visible'] || $clinicBranding['subtitle_visible'])
        <div class="sc-brand" style="--clinic-brand-logo-size: {{ $clinicBranding['logo_size_px'] }}px">

            @if($clinicBranding['logo_visible'])
            @if($clinicBranding['logo_url'])
                <img class="sc-brand-logo" data-custom-brand-logo src="{{ $clinicBranding['logo_url'] }}" alt="{{ __('remaining.settings.logo_alt') }}" onerror="this.hidden=true">
            @endif
            @endif

            @if($clinicBranding['name_visible'] || $clinicBranding['subtitle_visible'])
            <div class="sc-brand-copy">
                @if($clinicBranding['name_visible'])<div class="sc-brand-name">{{ $clinicBranding['clinic_name'] }}</div>@endif
                @if($clinicBranding['subtitle_visible'])<div class="sc-brand-sub">{{ __('ui.navigation.brand_subtitle') }}</div>@endif
            </div>
            @endif

        </div>
        @endif

        <nav class="sc-nav" aria-label="{{ __('ui.navigation.main') }}">
            @php($role = auth()->user()?->role)

            @if($role === 'administrator')
                <a href="{{ route('dashboard') }}" class="sc-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" {{ request()->routeIs('dashboard') ? 'aria-current=page' : '' }}>
                    <span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 11.5 12 4l9 7.5"/><path d="M5 10v10h14V10"/><path d="M9 20v-6h6v6"/></svg></span>
                    {{ __('ui.navigation.dashboard') }}
                </a>
            @endif

            @if(in_array($role, ['administrator', 'doctor', 'nurse', 'receptionist'], true))
                <div class="sc-nav-section">
                    <div class="sc-nav-heading">CLINICAL MANAGEMENT</div>
                    <a href="{{ route('patients.index') }}" class="sc-nav-item {{ request()->routeIs('patients.*') ? 'active' : '' }}" {{ request()->routeIs('patients.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4.2 3.4-6 8-6s7.2 1.8 8 6"/></svg></span>{{ __('ui.navigation.patients') }}</a>
                    <a href="{{ route('appointments.index') }}" class="sc-nav-item {{ request()->routeIs('appointments.*') ? 'active' : '' }}" {{ request()->routeIs('appointments.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4M16 3v4M4 10h16"/><path d="M8 14h2M14 14h2M8 17h2"/></svg></span>{{ __('ui.navigation.appointments') }}</a>
                    @if(in_array($role, ['administrator', 'doctor', 'nurse'], true))
                        <a href="{{ route('dental-chart.index') }}" class="sc-nav-item {{ request()->routeIs('dental-chart.*') ? 'active' : '' }}" {{ request()->routeIs('dental-chart.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M7 3c2.2 0 3 1.6 5 1.6S14.8 3 17 3c2.8 0 4 2.8 4 5.7 0 3.2-1.8 5.2-2.7 7.8-.7 2-1.7 3.5-3.5 3.5-1.9 0-2-2.2-2.8-2.2-.8 0-.9 2.2-2.8 2.2-1.8 0-2.8-1.5-3.5-3.5C6.8 13.9 5 11.9 5 8.7 5 5.8 6.2 3 7 3Z"/></svg></span>{{ __('ui.navigation.dental_chart') }}</a>
                        <a href="{{ route('treatments.index') }}" class="sc-nav-item {{ request()->routeIs('treatments.*') ? 'active' : '' }}" {{ request()->routeIs('treatments.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 4h12v16H6z"/><path d="M9 8h6M9 12h6M9 16h4"/></svg></span>{{ __('ui.navigation.treatments') }}</a>
                        <a href="{{ route('prescriptions.index') }}" class="sc-nav-item {{ request()->routeIs('prescriptions.*') ? 'active' : '' }}" {{ request()->routeIs('prescriptions.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h12v18H6zM9 8h6M9 12h6M9 16h3"/><path d="M4 6H3v15h13"/></svg></span>{{ __('prescriptions.nav') }}</a>
                    @endif
                </div>
            @endif

            @if(in_array($role, ['administrator', 'receptionist'], true))
                <div class="sc-nav-section">
                    <div class="sc-nav-heading">FINANCIAL MANAGEMENT</div>
                    <a href="{{ route('billing.index') }}" class="sc-nav-item {{ request()->routeIs('billing.*') ? 'active' : '' }}" {{ request()->routeIs('billing.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2zM9 8h6M9 12h6M9 16h3"/></svg></span>{{ __('ui.navigation.billing') }} &amp; Invoices</a>
                    <a href="{{ route('payments.index') }}" class="sc-nav-item {{ request()->routeIs('payments.*') ? 'active' : '' }}" {{ request()->routeIs('payments.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/></svg></span>{{ __('ui.navigation.payments') }}</a>
                    @if($role === 'administrator')
                        <a href="{{ route('income-expenses.index') }}" class="sc-nav-item {{ request()->routeIs('income-expenses.*') ? 'active' : '' }}" {{ request()->routeIs('income-expenses.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 3 3 6-7"/><path d="M16 6h4v4"/></svg></span>{{ __('ui.navigation.income_expenses') }}</a>
                    @endif
                </div>
            @endif

            @if($role === 'administrator')
                @php($inventoryOpen = request()->routeIs('inventory.*', 'purchases.*', 'assets.*'))
                <section class="sc-nav-section sc-nav-group">
                    <button type="button" class="sc-nav-group-toggle" aria-expanded="{{ $inventoryOpen ? 'true' : 'false' }}" aria-controls="scNavInventory" data-sc-nav-toggle>
                        <span>INVENTORY &amp; ASSETS</span><svg class="sc-nav-chevron" viewBox="0 0 16 16" aria-hidden="true"><path d="m3 6 5 5 5-5"/></svg>
                    </button>
                    <div class="sc-nav-group-panel" id="scNavInventory" @unless($inventoryOpen) hidden @endunless>
                        <a href="{{ route('inventory.index') }}" class="sc-nav-item {{ request()->routeIs('inventory.*') ? 'active' : '' }}" {{ request()->routeIs('inventory.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5M12 8v5"/></svg></span>{{ __('inventory.nav') }}</a>
                        <a href="{{ route('purchases.index') }}" class="sc-nav-item {{ request()->routeIs('purchases.*') ? 'active' : '' }}" {{ request()->routeIs('purchases.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16l-1.5 13h-13zM8 7a4 4 0 0 1 8 0"/></svg></span>{{ __('purchases.title') }}</a>
                        <a href="{{ route('assets.index') }}" class="sc-nav-item {{ request()->routeIs('assets.*') ? 'active' : '' }}" {{ request()->routeIs('assets.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 5h16v12H4zM8 21h8M12 17v4"/><path d="M8 9h8M8 13h5"/></svg></span>{{ __('assets.title') }}</a>
                    </div>
                </section>

                <section class="sc-nav-section sc-nav-group">
                    @php($staffOpen = request()->routeIs('staff.*', 'users.*'))
                    <button type="button" class="sc-nav-group-toggle" aria-expanded="{{ $staffOpen ? 'true' : 'false' }}" aria-controls="scNavStaff" data-sc-nav-toggle>
                        <span>STAFF &amp; ADMINISTRATION</span><svg class="sc-nav-chevron" viewBox="0 0 16 16" aria-hidden="true"><path d="m3 6 5 5 5-5"/></svg>
                    </button>
                    <div class="sc-nav-group-panel" id="scNavStaff" @unless($staffOpen) hidden @endunless>
                        <a href="{{ route('staff.index') }}" class="sc-nav-item {{ request()->routeIs('staff.*') ? 'active' : '' }}" {{ request()->routeIs('staff.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20c.7-3.5 2.7-5 6-5s5.3 1.5 6 5M14 16c3-.1 5.2 1.2 6 4"/></svg></span>{{ __('ui.navigation.staff') }}</a>
                        <a href="{{ route('users.index') }}" class="sc-nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}" {{ request()->routeIs('users.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 20 6v5c0 5-3.2 8.5-8 10-4.8-1.5-8-5-8-10V6l8-3Z"/><path d="m9 12 2 2 4-4"/></svg></span>{{ __('ui.navigation.users') }} &amp; Roles</a>
                    </div>
                </section>

                <section class="sc-nav-section sc-nav-group">
                    @php($systemOpen = request()->routeIs('reports.*', 'settings.*'))
                    <button type="button" class="sc-nav-group-toggle" aria-expanded="{{ $systemOpen ? 'true' : 'false' }}" aria-controls="scNavSystem" data-sc-nav-toggle>
                        <span>SYSTEM</span><svg class="sc-nav-chevron" viewBox="0 0 16 16" aria-hidden="true"><path d="m3 6 5 5 5-5"/></svg>
                    </button>
                    <div class="sc-nav-group-panel" id="scNavSystem" @unless($systemOpen) hidden @endunless>
                        <a href="{{ route('reports.index') }}" class="sc-nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}" {{ request()->routeIs('reports.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19V5M4 19h17"/><path d="m7 15 4-4 3 2 5-7"/></svg></span>{{ __('ui.navigation.reports') }}</a>
                        <a href="{{ route('settings.index') }}" class="sc-nav-item {{ request()->routeIs('settings.*') ? 'active' : '' }}" {{ request()->routeIs('settings.*') ? 'aria-current=page' : '' }}><span class="sc-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.8 1.8 0 0 0 .4 2l.1.1-1.8 1.8-.1-.1a1.8 1.8 0 0 0-2-.4 1.8 1.8 0 0 0-1.1 1.7v.2h-2.6v-.2a1.8 1.8 0 0 0-1.1-1.7 1.8 1.8 0 0 0-2 .4l-.1.1-1.8-1.8.1-.1a1.8 1.8 0 0 0 .4-2 1.8 1.8 0 0 0-1.7-1.1H6v-2.6h.2A1.8 1.8 0 0 0 7.9 10a1.8 1.8 0 0 0-.4-2l-.1-.1 1.8-1.8.1.1a1.8 1.8 0 0 0 2 .4A1.8 1.8 0 0 0 12.4 5v-.2H15V5a1.8 1.8 0 0 0 1.1 1.7 1.8 1.8 0 0 0 2-.4l.1-.1L20 8l-.1.1a1.8 1.8 0 0 0-.4 2 1.8 1.8 0 0 0 1.7 1.1h.2v2.6h-.2a1.8 1.8 0 0 0-1.8 1.2Z"/></svg></span>{{ __('ui.navigation.settings') }}</a>
                    </div>
                </section>
            @endif
        </nav>

        @vite('resources/js/app.js')

        <div class="sc-sidebar-bottom">

            <svg class="sc-tooth-large" viewBox="0 0 64 64" fill="none">
                <path
                    d="M18 7c5 0 8 4 14 4s9-4 14-4c7 0 12 7 12 15
                    0 10-5 16-7 24-2 7-5 11-10 11-5 0-6-7-9-7s-4 7-9 7
                    c-5 0-8-4-10-11C11 38 6 32 6 22 6 14 11 7 18 7Z"
                    stroke="currentColor"
                    stroke-width="2"
                    opacity=".75"
                />
                <path
                    d="M21 17c3 2 6 3 11 3s8-1 11-3"
                    stroke="currentColor"
                    stroke-width="2"
                    opacity=".55"
                />
            </svg>

            <div class="sc-sidebar-slogan">
                {{ __('remaining.layout.tagline1') }}<br>
                {{ __('remaining.layout.tagline2') }}
            </div>

        </div>
    </aside>

    <div class="sc-overlay" id="scOverlay"></div>

    {{-- =========================================================
         MAIN
         ========================================================= --}}
    <main class="sc-main">

        {{-- =====================================================
             TOPBAR
             ===================================================== --}}
        <header class="sc-topbar">

            <button
                class="sc-mobile-toggle"
                id="scMobileToggle"
                type="button"
                aria-label="{{ __('ui.navigation.open_navigation') }}"
            >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <div class="sc-search" data-global-search data-search-url="{{ route('global-search') }}">

                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-4-4"/>
                </svg>

                <input
                    type="search"
                    data-global-search-input
                    aria-label="{{ __('ui.navigation.search_placeholder') }}"
                    aria-controls="scGlobalSearchResults"
                    aria-expanded="false"
                    autocomplete="off"
                    placeholder="{{ __('ui.navigation.search_placeholder') }}"
                >
                <div class="sc-search-results" id="scGlobalSearchResults" data-global-search-results role="list" hidden></div>
                <span class="sc-search-status" data-global-search-status aria-live="polite"></span>
            </div>

            <div class="sc-top-right">
                @php($profileUser = auth()->user())
                @php($profileInitials = collect(preg_split('/\\s+/', trim($profileUser->name ?? '')))->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode(''))

                <div class="sc-reminder-menu" data-reminder-menu
                    data-list-url="{{ route('appointment-reminders.index') }}"
                    data-read-url-template="{{ route('appointment-reminders.read', ['appointmentReminder' => '__REMINDER_ID__']) }}">
                    <button class="sc-top-icon" type="button" aria-label="{{ __('ui.navigation.reminders') }}" aria-expanded="false" aria-controls="scReminderPanel" data-reminder-toggle>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                            <path d="M10 21h4"/>
                        </svg>

                        <span class="sc-notification-badge" data-reminder-badge hidden></span>
                    </button>
                    <section class="sc-reminder-panel" id="scReminderPanel" aria-label="{{ __('ui.navigation.reminders') }}" aria-live="polite" hidden data-reminder-panel>
                        <input type="hidden" value="{{ csrf_token() }}" data-reminder-csrf>
                        <div class="sc-reminder-panel-head">
                            <strong>{{ __('ui.navigation.reminders') }}</strong>
                            <span data-reminder-count>{{ __('remaining.layout.loading') }}</span>
                        </div>
                        <div class="sc-reminder-list" data-reminder-list>
                            <p class="sc-reminder-empty">{{ __('remaining.layout.loading_reminders') }}</p>
                        </div>
                    </section>
                </div>

                <button class="sc-top-icon" type="button" data-theme-toggle aria-label="{{ __('ui.navigation.dark_mode') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M20 15.2A8.5 8.5 0 0 1 8.8 4a8.5 8.5 0 1 0 11.2 11.2Z"/>
                    </svg>
                </button>

                <div class="sc-profile-menu-wrap" data-profile-menu>
                    <button class="sc-doctor" type="button" data-profile-toggle aria-label="{{ __('ui.navigation.open_profile') }}"
                            aria-haspopup="menu" aria-expanded="false" aria-controls="scProfileMenu">
                        <span class="sc-avatar">{{ $profileInitials ?: 'U' }}</span>
                        <span class="sc-doctor-info">
                            <span class="sc-doctor-name">{{ $profileUser->name }}</span>
                            <span class="sc-doctor-role">{{ in_array($profileUser->role, ['administrator', 'doctor', 'nurse', 'receptionist'], true) ? __('ui.users.'.$profileUser->role) : ucfirst(str_replace('_', ' ', $profileUser->role)) }}</span>
                        </span>
                        <svg class="sc-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </button>

                    <nav class="sc-profile-dropdown" id="scProfileMenu" aria-label="{{ __('ui.navigation.profile_menu') }}" role="menu" hidden>
                        @if ($profileUser->status === 'active' && $profileUser->role === 'administrator')
                            <a href="{{ route('settings.index') }}#account" role="menuitem" data-profile-menu-item>{{ __('ui.navigation.account_settings') }}</a>
                            <a href="{{ route('settings.index') }}" role="menuitem" data-profile-menu-item>{{ __('ui.navigation.settings') }}</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" role="none" data-profile-logout>
                            @csrf
                            <button type="submit" role="menuitem" data-profile-menu-item>{{ __('ui.navigation.logout') }}</button>
                        </form>
                    </nav>
                </div>

            </div>

        </header>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const reminderText = {{ \Illuminate\Support\Js::from([
                    'unread' => __('ui.common.unread_count', ['count' => ':count']),
                    'empty' => __('ui.common.no_reminders'),
                    'markRead' => __('ui.common.mark_read'),
                    'read' => __('ui.common.read'),
                    'updateFailed' => __('ui.common.update_reminder_failed'),
                    'unavailable' => __('ui.common.reminders_unavailable'),
                    'unableLoad' => __('ui.common.unable_load_reminders'),
                    'phone' => __('ui.common.phone_value', ['phone' => ':phone']),
                    'reason' => __('ui.common.reason_value', ['reason' => ':reason']),
                    'notes' => __('ui.common.notes_value', ['notes' => ':notes']),
                    'datetime' => __('ui.common.reminder_datetime', ['date' => ':date', 'time' => ':time']),
                ]) }};
                const menu = document.querySelector('[data-reminder-menu]');
                if (!menu) return;

                const toggle = menu.querySelector('[data-reminder-toggle]');
                const panel = menu.querySelector('[data-reminder-panel]');
                const badge = menu.querySelector('[data-reminder-badge]');
                const countLabel = menu.querySelector('[data-reminder-count]');
                const list = menu.querySelector('[data-reminder-list]');
                const csrf = menu.querySelector('[data-reminder-csrf]').value;
                let loaded = false;

                const updateBadge = (count) => {
                    const value = Number(count) || 0;
                    badge.textContent = value > 99 ? '99+' : String(value);
                    badge.hidden = value === 0;
                    countLabel.textContent = reminderText.unread.replace(':count', String(value));
                };

                const render = (reminders) => {
                    list.replaceChildren();
                    if (!reminders.length) {
                        const empty = document.createElement('p');
                        empty.className = 'sc-reminder-empty';
                        empty.textContent = reminderText.empty;
                        list.append(empty);
                        return;
                    }

                    reminders.forEach((reminder) => {
                        const item = document.createElement('article');
                        item.className = `sc-reminder-item${reminder.is_read ? '' : ' is-unread'}`;
                        const name = document.createElement('strong');
                        name.textContent = reminder.patient_name || {{ \Illuminate\Support\Js::from(__('ui.appointments.patient')) }};
                        const details = document.createElement('p');
                        details.textContent = `${reminderText.phone.replace(':phone', reminder.patient_phone || '—')} · ${reminderText.datetime.replace(':date', reminder.appointment_date).replace(':time', reminder.appointment_time)}`;
                        const reason = document.createElement('p');
                        reason.textContent = reminderText.reason.replace(':reason', reminder.reason || '—');
                        const notes = document.createElement('p');
                        notes.textContent = reminderText.notes.replace(':notes', reminder.notes || '—');
                        item.append(name, details, reason, notes);

                        if (!reminder.is_read) {
                            const readButton = document.createElement('button');
                            readButton.type = 'button';
                            readButton.className = 'sc-reminder-read';
                            readButton.textContent = reminderText.markRead;
                            readButton.addEventListener('click', async () => {
                                readButton.disabled = true;
                                try {
                                    const response = await fetch(menu.dataset.readUrlTemplate.replace('__REMINDER_ID__', reminder.id), {
                                        method: 'POST',
                                        credentials: 'same-origin',
                                        headers: {'Accept': 'application/json', 'X-CSRF-TOKEN': csrf},
                                    });
                                    if (!response.ok) throw new Error(reminderText.updateFailed);
                                    const result = await response.json();
                                    reminder.is_read = true;
                                    updateBadge(result.unread_count);
                                    render(reminders);
                                } catch {
                                    readButton.disabled = false;
                                    readButton.textContent = reminderText.updateFailed;
                                }
                            });
                            item.append(readButton);
                        } else {
                            const readLabel = document.createElement('span');
                            readLabel.className = 'sc-reminder-read-label';
                            readLabel.textContent = reminderText.read;
                            item.append(readLabel);
                        }

                        list.append(item);
                    });
                };

                const load = async () => {
                    try {
                        const response = await fetch(menu.dataset.listUrl, {credentials: 'same-origin', headers: {'Accept': 'application/json'}});
                        if (!response.ok) throw new Error(reminderText.unableLoad);
                        const data = await response.json();
                        updateBadge(data.unread_count);
                        render(data.reminders);
                        loaded = true;
                    } catch {
                        if (!loaded) {
                            list.textContent = reminderText.unavailable;
                            countLabel.textContent = '';
                        }
                    }
                };

                toggle.addEventListener('click', () => {
                    const opening = panel.hidden;
                    panel.hidden = !opening;
                    toggle.setAttribute('aria-expanded', String(opening));
                    if (opening) load();
                });
                document.addEventListener('click', (event) => {
                    if (!menu.contains(event.target)) {
                        panel.hidden = true;
                        toggle.setAttribute('aria-expanded', 'false');
                    }
                });
                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        panel.hidden = true;
                        toggle.setAttribute('aria-expanded', 'false');
                    }
                });

                load();
            });
        </script>
        <script>
            (() => {
                const button = document.querySelector('[data-theme-toggle]');
                if (!button || button.dataset.sharedThemeBound === 'true') return;
                const storageKey = 'smilecare_dark_mode';
                const darkLabel = @json(__('ui.navigation.dark_mode'));
                const lightLabel = @json(__('ui.navigation.light_mode'));
                const syncLabel = () => button.setAttribute('aria-label', document.body.classList.contains('dark-mode') ? lightLabel : darkLabel);
                document.body.classList.toggle('dark-mode', localStorage.getItem(storageKey) === 'enabled');
                syncLabel();
                button.dataset.sharedThemeBound = 'true';
                button.addEventListener('click', (event) => {
                    event.stopImmediatePropagation();
                    const dark = document.body.classList.toggle('dark-mode');
                    localStorage.setItem(storageKey, dark ? 'enabled' : 'disabled');
                    syncLabel();
                }, true);
            })();
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const wrapper = document.querySelector('[data-global-search]');
                if (!wrapper) return;

                const input = wrapper.querySelector('[data-global-search-input]');
                const results = wrapper.querySelector('[data-global-search-results]');
                const status = wrapper.querySelector('[data-global-search-status]');
                const copy = {{ \Illuminate\Support\Js::from([
                    'loading' => __('ui.global_search.loading'),
                    'empty' => __('ui.global_search.empty'),
                    'error' => __('ui.global_search.error'),
                    'minimum' => __('ui.global_search.minimum'),
                ]) }};
                let timer = null;
                let activeRequest = null;

                const close = () => {
                    results.hidden = true;
                    input.setAttribute('aria-expanded', 'false');
                };
                const showMessage = (message) => {
                    results.replaceChildren();
                    const item = document.createElement('div');
                    item.className = 'sc-search-message';
                    item.textContent = message;
                    results.append(item);
                    results.hidden = false;
                    input.setAttribute('aria-expanded', 'true');
                    status.textContent = message;
                };
                const render = (items) => {
                    results.replaceChildren();
                    if (!items.length) {
                        showMessage(copy.empty);
                        return;
                    }
                    items.forEach((result) => {
                        const link = document.createElement('a');
                        link.className = 'sc-search-result';
                        link.href = result.url;
                        const kind = document.createElement('span');
                        kind.className = 'sc-search-kind';
                        kind.textContent = result.kind_label;
                        const title = document.createElement('strong');
                        title.textContent = result.title;
                        const detail = document.createElement('span');
                        detail.className = 'sc-search-detail';
                        detail.textContent = result.details;
                        link.append(kind, title, detail);
                        results.append(link);
                    });
                    results.hidden = false;
                    input.setAttribute('aria-expanded', 'true');
                    status.textContent = `${items.length}`;
                };
                const search = async (term) => {
                    if (activeRequest) activeRequest.abort();
                    if (term.length < 2) {
                        if (term.length) showMessage(copy.minimum);
                        else close();
                        return;
                    }
                    const controller = new AbortController();
                    activeRequest = controller;
                    showMessage(copy.loading);
                    try {
                        const url = new URL(wrapper.dataset.searchUrl, window.location.origin);
                        url.searchParams.set('q', term);
                        const response = await fetch(url, {
                            credentials: 'same-origin',
                            headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
                            signal: controller.signal,
                        });
                        if (!response.ok) throw new Error(copy.error);
                        const data = await response.json();
                        if (activeRequest === controller) render(data.results || []);
                    } catch (error) {
                        if (error.name !== 'AbortError' && activeRequest === controller) showMessage(copy.error);
                    } finally {
                        if (activeRequest === controller) activeRequest = null;
                    }
                };

                input.addEventListener('input', () => {
                    clearTimeout(timer);
                    const term = input.value.trim();
                    timer = setTimeout(() => search(term), 250);
                });
                input.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') close();
                    if (event.key === 'ArrowDown') results.querySelector('a')?.focus();
                });
                results.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') { close(); input.focus(); }
                });
                document.addEventListener('click', (event) => {
                    if (!wrapper.contains(event.target)) close();
                });
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const wrapper = document.querySelector('[data-profile-menu]');
                if (!wrapper) return;

                const toggle = wrapper.querySelector('[data-profile-toggle]');
                const menu = wrapper.querySelector('#scProfileMenu');
                const items = () => [...menu.querySelectorAll('[data-profile-menu-item]')]
                    .filter((item) => !item.disabled && item.offsetParent !== null);

                const closeMenu = (restoreFocus = false) => {
                    menu.hidden = true;
                    toggle.setAttribute('aria-expanded', 'false');
                    toggle.setAttribute('aria-label', {{ \Illuminate\Support\Js::from(__('ui.navigation.open_profile')) }});
                    if (restoreFocus) toggle.focus();
                };
                const openMenu = (focusFirst = false) => {
                    menu.hidden = false;
                    toggle.setAttribute('aria-expanded', 'true');
                    toggle.setAttribute('aria-label', {{ \Illuminate\Support\Js::from(__('ui.common.profile_menu_close')) }});
                    if (focusFirst) items()[0]?.focus();
                };

                toggle.addEventListener('click', () => {
                    if (menu.hidden) openMenu();
                    else closeMenu();
                });
                toggle.addEventListener('keydown', (event) => {
                    if (event.key === 'ArrowDown') {
                        event.preventDefault();
                        openMenu(true);
                    }
                });
                menu.addEventListener('keydown', (event) => {
                    const menuItems = items();
                    const currentIndex = menuItems.indexOf(document.activeElement);
                    let nextIndex = null;
                    if (event.key === 'Escape') {
                        event.preventDefault();
                        closeMenu(true);
                        return;
                    }
                    if (event.key === 'ArrowDown') nextIndex = (currentIndex + 1) % menuItems.length;
                    if (event.key === 'ArrowUp') nextIndex = (currentIndex - 1 + menuItems.length) % menuItems.length;
                    if (event.key === 'Home') nextIndex = 0;
                    if (event.key === 'End') nextIndex = menuItems.length - 1;
                    if (nextIndex !== null && menuItems.length) {
                        event.preventDefault();
                        menuItems[nextIndex]?.focus();
                    }
                });
                menu.addEventListener('click', (event) => {
                    if (event.target.closest('[data-profile-menu-item]')) closeMenu();
                });
                document.addEventListener('click', (event) => {
                    if (!wrapper.contains(event.target)) closeMenu();
                });
                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !menu.hidden) closeMenu(true);
                });
            });
        </script>
