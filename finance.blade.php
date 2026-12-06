<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ps', 'fa'], true) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · DentalCare</title>
    <style>
        :root {
            --navy: #08243f;
            --navy-2: #0d3151;
            --blue: #0866f5;
            --blue-light: #eaf5ff;
            --green: #20b486;
            --text: #112b46;
            --sub: #52657a;
            --muted: #8190a0;
            --bg: #f5f9fc;
            --line: #e6edf3;
            --shadow: 0 4px 18px rgba(23,55,82,.055);
            --radius: 11px;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--text); font: 13px Inter,-apple-system,BlinkMacSystemFont,"Segoe UI",Arial,sans-serif; }
        button,input,select { font: inherit; }
        button,a { cursor: pointer; }
        a { color: inherit; text-decoration: none; }
        .app { min-height: 100vh; }
        .sidebar {
            position: fixed; inset: 0 auto 0 0; z-index: 10; width: 225px;
            display: flex; flex-direction: column; padding: 17px 12px;
            color: #fff; background: linear-gradient(180deg,#071f37,#092b49 48%,#071f37);
        }
        .brand { display: flex; align-items: center; gap: 9px; padding: 0 12px 24px; font-size: 19px; font-weight: 750; letter-spacing: -.4px; }
        .brand-icon { width: 34px; height: 34px; flex: 0 0 34px; color: #36a4ff; }
        .brand-accent { color: #41a8ff; }
        .nav-label { padding: 8px 12px; color: #7f9ab1; font-size: 9px; letter-spacing: .12em; text-transform: uppercase; }
        .nav a { display: flex; align-items: center; gap: 11px; min-height: 43px; margin: 2px 0; padding: 0 12px; border-radius: 8px; color: #d0dce7; font-size: 12px; }
        .nav a:hover { background: #ffffff12; color: white; }
        .nav a.active { color: #fff; background: linear-gradient(90deg,#1675d0,#0866f5); box-shadow: 0 4px 12px #0002; }
        .nav svg { width: 17px; height: 17px; flex: none; color: #9cb5ca; }
        .nav a.active svg { color: white; }
        .side-foot { margin-top: auto; padding: 18px 8px 5px; color: #83c8f3; text-align: center; font-size: 11px; line-height: 1.6; }
        .main { min-height: 100vh; margin-left: 225px; }
        .topbar { position: sticky; top: 0; z-index: 5; display: flex; align-items: center; gap: 18px; height: 60px; padding: 0 25px; border-bottom: 1px solid var(--line); background: #fff; }
        .mobile-toggle { display: none; place-items: center; width: 34px; height: 34px; border: 0; border-radius: 7px; background: #edf5fb; color: var(--navy); }
        .global-search { display: flex; align-items: center; gap: 9px; width: min(430px,48vw); height: 38px; padding: 0 11px; border: 1px solid #edf1f6; border-radius: 8px; background: #f5f8fc; color: #7789a2; }
        .global-search svg { width: 17px; height: 17px; flex: none; }
        .global-search input { width: 100%; min-width: 0; border: 0; outline: 0; background: transparent; color: var(--text); font-size: 11px; }
        .global-search input::placeholder { color: #71819b; }
        .header-spacer { flex: 1; }
        .header-actions { display: flex; align-items: center; gap: 18px; }
        .notification { position: relative; display: grid; place-items: center; width: 30px; height: 34px; border: 0; background: transparent; color: #526b88; }
        .notification svg { width: 20px; height: 20px; }
        .reports-theme-toggle { display: grid; place-items: center; width: 30px; height: 34px; border: 0; border-radius: 7px; background: transparent; color: #263d5c; cursor: pointer; }
        .reports-theme-toggle:hover { background: #f0f4f9; }
        .reports-theme-toggle svg { width: 19px; height: 19px; }
        .notification:after { position: absolute; top: 4px; right: 2px; width: 8px; height: 8px; border: 1px solid #fff; border-radius: 50%; background: #f04452; content: ""; }
        .profile { display: flex; align-items: center; gap: 9px; font-size: 11px; font-weight: 700; white-space: nowrap; }
        .avatar { display: grid; place-items: center; width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg,#e2eef8,#aac5db); color: var(--navy); }
        .profile small { display: block; margin-top: 2px; color: var(--muted); font-size: 9px; font-weight: 400; }
        .profile-chevron { color: #647796; font-size: 15px; }
        .content { max-width: 1500px; margin: auto; padding: 23px 24px 36px; }
        .staff-shell .sidebar { width: 211px; }
        .staff-shell .main { margin-left: 211px; }
        .staff-shell .brand { padding-bottom: 21px; }
        .staff-shell .brand small { display: block; margin-top: 3px; color: #9fb4c7; font-size: 9px; font-weight: 400; }
        .staff-shell .nav a { min-height: 42px; }
        .staff-shell .notification:after { top: 1px; right: 0; width: 14px; height: 14px; border: 0; color: #fff; content: "3"; font-size: 9px; font-weight: 700; line-height: 14px; text-align: center; }
        .heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 18px; margin-bottom: 21px; }
        .heading h1 { margin: 0 0 6px; color: var(--navy); font-size: 24px; letter-spacing: -.5px; }
        .heading p { margin: 0; color: var(--muted); font-size: 12px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 15px; border: 0; border-radius: 8px; font-size: 12px; font-weight: 700; }
        .btn-primary { background: var(--blue); color: white; box-shadow: 0 4px 10px #0866f530; }
        .btn-primary:hover { background: #0057df; }
        .btn-light { background: #edf5fb; color: var(--navy); }
        .field { height: 36px; padding: 0 10px; border: 1px solid var(--line); border-radius: 7px; outline: none; background: white; color: var(--text); font-size: 11px; }
        .field:focus { border-color: #86bdf0; box-shadow: 0 0 0 3px #2385df16; }
        .overlay { display: none; }
        @media(max-width:1050px) {
            .sidebar { width: 190px; }
            .main { margin-left: 190px; }
            .content { padding: 22px 18px 32px; }
            .topbar { padding: 0 18px; }
            .staff-shell .sidebar { width: 190px; }
            .staff-shell .main { margin-left: 190px; }
        }
        @media(max-width:700px) {
            .sidebar { width: 230px; transform: translateX(-100%); transition: transform .2s ease; }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .staff-shell .sidebar { width: 230px; }
            .staff-shell .main { margin-left: 0; }
            .mobile-toggle { display: grid; flex: 0 0 34px; }
            .topbar { gap: 10px; padding: 0 13px; }
            .global-search { width: auto; flex: 1; }
            .header-actions { gap: 8px; }
            .profile { gap: 5px; }
            .profile small,.profile-chevron { display: none; }
            .content { padding: 19px 14px 30px; }
            .overlay { position: fixed; inset: 0; z-index: 8; background: #071f3780; }
            .overlay.open { display: block; }
        }
        @media(max-width:430px) {
            .brand { font-size: 17px; }
            .profile > span:last-of-type { display: none; }
            .global-search { height: 35px; }
            .global-search input { font-size: 10px; }
        }
    </style>
</head>
<body>
<div class="app {{ request()->routeIs('staff.*', 'users.*', 'reports.*') ? 'staff-shell' : '' }}">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <svg class="brand-icon" viewBox="0 0 64 64" fill="none" aria-hidden="true"><path d="M17 8c5 0 9 4 15 4s10-4 15-4c8 0 13 7 13 16 0 11-5 17-8 26-2 6-5 10-10 10-5 0-6-6-10-6s-5 6-10 6c-5 0-8-4-10-10C9 41 4 35 4 24 4 15 9 8 17 8Z" fill="currentColor"/><path d="M32 12v20M22 22h20" stroke="white" stroke-width="3" stroke-linecap="round"/></svg>
            @if(request()->routeIs('staff.*', 'users.*', 'reports.*'))
                <span>SmileCare<small>Dental Clinic System</small></span>
            @else
                <span>Dental<span class="brand-accent">Care</span></span>
            @endif
        </div>
        <nav class="nav" aria-label="{{ __('remaining.layout.main_navigation') }}">
            @if(request()->routeIs('staff.*', 'users.*', 'reports.*'))
                <a href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 11.5 9-7.5 9 7.5M5 10v10h14V10M9 20v-6h6v6"/></svg>Dashboard</a>
                <a href="{{ route('patients.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4.2 3.4-6 8-6s7.2 1.8 8 6"/></svg>Patients</a>
                <a href="{{ route('appointments.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4m8-4v4M4 10h16"/></svg>Appointments</a>
                <a href="{{ route('dental-chart.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3c-2 0-3 2-5 2S4 8 4 10c0 3 2 5 3 8 1 2 2 3 3 3s1-3 2-3 1 3 2 3 2-1 3-3c1-3 3-5 3-8 0-2-1-5-3-5s-3-2-5-2Z"/></svg>Dental Chart</a>
                <a href="{{ route('treatments.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 4h12v16H6zM9 8h6M9 12h6M9 16h4"/></svg>Treatments</a>
                <a href="{{ route('payments.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/></svg>Payments</a>
                <a class="{{ request()->routeIs('staff.*') ? 'active' : '' }}" href="{{ route('staff.index') }}" {{ request()->routeIs('staff.*') ? 'aria-current=page' : '' }}><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20c.7-3.5 2.7-5 6-5s5.3 1.5 6 5M14 16c3-.1 5.2 1.2 6 4"/></svg>Doctors / Staff</a>
                <a class="{{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}" {{ request()->routeIs('users.*') ? 'aria-current=page' : '' }}><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 20 6v5c0 5-3.2 8.5-8 10-4.8-1.5-8-5-8-10V6z"/><path d="m9 12 2 2 4-4"/></svg>Users &amp; Roles</a>
                <a class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}" {{ request()->routeIs('reports.*') ? 'aria-current=page' : '' }}><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19V5M4 19h17m-14-4 4-4 3 2 5-7"/></svg>Reports</a>
                <a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19 15a2 2 0 0 0 .4 2l-2.4 2.4a2 2 0 0 0-2-.4 2 2 0 0 0-1 1.8h-3a2 2 0 0 0-1-1.8 2 2 0 0 0-2 .4L5.6 17a2 2 0 0 0 .4-2 2 2 0 0 0-1.8-1v-3a2 2 0 0 0 1.8-1 2 2 0 0 0-.4-2L8 5.6a2 2 0 0 0 2 .4 2 2 0 0 0 1-1.8h3a2 2 0 0 0 1 1.8 2 2 0 0 0 2-.4L19.4 8a2 2 0 0 0-.4 2 2 2 0 0 0 1.8 1v3a2 2 0 0 0-1.8 1Z"/></svg>Settings</a>
            @else
                <div class="nav-label">{{ __('remaining.layout.workspace') }}</div>
                <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 11.5 9-7.5 9 7.5M5 10v10h14V10M9 20v-6h6v6"/></svg>Dashboard</a>
                <a class="{{ request()->routeIs('patients.*') ? 'active' : '' }}" href="{{ route('patients.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4.2 3.4-6 8-6s7.2 1.8 8 6"/></svg>Patients</a>
                <a class="{{ request()->routeIs('appointments.*') ? 'active' : '' }}" href="{{ route('appointments.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4m8-4v4M4 10h16"/></svg>Appointments</a>
                <a class="{{ request()->routeIs('treatments.*') ? 'active' : '' }}" href="{{ route('treatments.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 4h12v16H6zM9 8h6M9 12h6M9 16h4"/></svg>Treatments</a>
                <a class="{{ request()->routeIs('dental-chart.*', 'patients.dental-chart.*') ? 'active' : '' }}" href="{{ route('dental-chart.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 5h16v14H4zM8 9h8M8 13h8M8 17h4"/></svg>Dental Charts</a>
                <div class="nav-label">{{ __('remaining.layout.finance') }}</div>
                <a class="{{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/></svg>Payments</a>
            @endif
        </nav>
        <div class="side-foot">Healthy Smiles<br>Brighter Futures</div>
    </aside>
    <div class="overlay" id="overlay"></div>
    <main class="main">
        <header class="topbar">
            <button class="mobile-toggle" id="menuToggle" aria-label="Open menu">☰</button>
            <label class="global-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            <input type="search" placeholder="{{ request()->routeIs('reports.*') ? 'Search patients, appointments, reports...' : (request()->routeIs('users.*') ? 'Search users, roles, or permissions...' : (request()->routeIs('staff.*') ? 'Search staff members, roles, or departments...' : (request()->routeIs('payments.*') ? 'Search patients, invoices...' : 'Search patients, invoices, payments...'))) }}" aria-label="{{ request()->routeIs('reports.*') ? 'Search patients, appointments, reports' : (request()->routeIs('users.*') ? 'Search users, roles, or permissions' : (request()->routeIs('staff.*') ? 'Search staff members, roles, or departments' : 'Search patients, invoices, and payments')) }}">
            </label>
            <span class="header-spacer"></span>
            <div class="header-actions">
                <button class="notification" type="button" aria-label="Notifications"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg></button>
                @if(request()->routeIs('reports.*'))
                    <button class="reports-theme-toggle" id="reportsThemeToggle" type="button" aria-label="Toggle dark mode" aria-pressed="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.5 15.2A8.5 8.5 0 0 1 8.8 3.5 8.8 8.8 0 1 0 20.5 15.2Z"/></svg></button>
                @endif
                @if(request()->routeIs('staff.*', 'users.*', 'reports.*'))
                    <div class="profile"><span class="avatar">AK</span><span>Dr. Said Khan<small>Administrator</small></span><span class="profile-chevron">⌄</span></div>
                @else
                    <div class="profile"><span class="avatar">DR</span><span>Dr. Sarah Johnson<small>Dentist</small></span><span class="profile-chevron">⌄</span></div>
                @endif
            </div>
        </header>
        <div class="content">@yield('content')</div>
    </main>
</div>
<script>
(()=>{const side=document.getElementById('sidebar'),overlay=document.getElementById('overlay'),toggle=document.getElementById('menuToggle');toggle?.addEventListener('click',()=>{side.classList.toggle('open');overlay.classList.toggle('open')});overlay?.addEventListener('click',()=>{side.classList.remove('open');overlay.classList.remove('open')});const themeToggle=document.getElementById('reportsThemeToggle');themeToggle?.addEventListener('click',()=>{const dark=document.body.classList.toggle('dark-mode');themeToggle.setAttribute('aria-pressed',String(dark));});})();
</script>
@yield('scripts')
</body>
</html>
