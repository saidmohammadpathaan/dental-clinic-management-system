<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ps', 'fa'], true) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('ui.users.title') }} · SmileCare Dental Clinic</title>
    @include('layouts.dashboard-styles')
<style>
.users-page{--u-blue:#0866f5;--u-ink:#101b32;--u-muted:#647796;--u-line:#e5edf5;color:var(--u-ink);min-width:0}
.users-page *{box-sizing:border-box}.users-page .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 15px;border:0;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer}.users-page .btn-primary{background:#0866f5;color:#fff;box-shadow:0 4px 10px #0866f530}.users-page .btn-primary:hover{background:#0057df}.users-page .btn-light{background:#edf5fb;color:#102b49}.users-page .field{min-height:36px;padding:0 10px;border:1px solid #e1e9f1;border-radius:7px;outline:0;background:#fff;color:#243c5b;font:inherit;font-size:10px}.users-page .field:focus{border-color:#86bdf0;box-shadow:0 0 0 3px #2385df16}
.users-page .heading{display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:19px}
.users-page .heading h1{margin:0 0 4px;color:#0c1830;font-size:29px;font-weight:800;letter-spacing:-.8px}
.users-page .heading p{margin:0;color:#617493;font-size:13px}
.users-page .add-user-btn{min-height:40px;padding:0 16px;white-space:nowrap}
.users-layout{display:grid;grid-template-columns:minmax(0,1fr) 218px;gap:14px;align-items:start}
.users-main,.users-side{min-width:0}
.users-main{display:grid;gap:13px}
.users-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.users-stat,.users-filters,.users-panel,.users-side-card{border:1px solid var(--u-line);border-radius:10px;background:#fff;box-shadow:0 3px 14px #183c5d08}
.users-stat{display:flex;align-items:flex-start;gap:12px;min-height:121px;min-width:0;padding:13px}
.users-stat.blue{background:linear-gradient(135deg,#f4faff,#fff);border-color:#dcecff}.users-stat.green{background:linear-gradient(135deg,#f1fff9,#fff);border-color:#d9f6e9}.users-stat.purple{background:linear-gradient(135deg,#faf6ff,#fff);border-color:#eee2ff}.users-stat.orange{background:linear-gradient(135deg,#fffaf0,#fff);border-color:#f8ead0}
.users-stat-icon{display:grid;place-items:center;flex:0 0 50px;width:50px;height:50px;border-radius:13px}
.users-stat-icon svg{width:24px;height:24px;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.users-stat.blue .users-stat-icon{background:#e2f0ff;color:#0876ff}.users-stat.green .users-stat-icon{background:#d9faeb;color:#08a96e}.users-stat.purple .users-stat-icon{background:#f0e4ff;color:#8d42e8}.users-stat.orange .users-stat-icon{background:#fff0d4;color:#ed9200}
.users-stat-copy{flex:1;min-width:0;padding-top:4px}.users-stat-label{display:block;margin-bottom:7px;color:#334c70;font-size:11px}.users-stat.blue .users-stat-label{color:#0876ff}.users-stat.orange .users-stat-label{color:#a85b00}.users-stat-value{display:block;font-size:22px;line-height:1.2;font-weight:800}.users-stat-foot{display:flex;justify-content:space-between;gap:4px;margin-top:9px;color:#71819b;font-size:9px;white-space:nowrap}.users-trend{color:#08a765;font-size:10px;font-weight:750}.users-trend.neutral{color:#647796}
.users-filters{display:grid;grid-template-columns:minmax(180px,1.4fr) minmax(140px,1fr) minmax(125px,.95fr) auto auto;gap:10px;align-items:end;padding:14px 15px}
.users-filter-field{display:grid;gap:6px;min-width:0}.users-filter-field label{color:#344d72;font-size:10px;font-weight:700}.users-filter-field .field{width:100%;min-width:0;height:37px;border-radius:7px;font-size:10px}.users-filter-button{height:37px;padding:0 15px;white-space:nowrap}.users-reset{background:#f0f4f9;color:#334a69}
.users-panel{overflow:hidden}.users-panel-head{padding:15px 16px 12px}.users-panel-head h2{margin:0;font-size:16px;font-weight:800;letter-spacing:-.3px}.users-panel-head p{margin:3px 0 0;color:#71819b;font-size:10px}.users-demo-label{display:block;margin-top:4px;color:#8190a0;font-size:9px}
.users-table-wrap{width:100%;overflow-x:auto;padding:0 8px}.users-table{width:100%;min-width:800px;border-collapse:collapse;white-space:nowrap}.users-table th{padding:12px 8px;background:#f3f7fc;color:#3f5577;font-size:10px;font-weight:700;text-align:left}.users-table td{padding:6px 8px;border-top:1px solid #edf1f6;color:#354b6d;font-size:10px;vertical-align:middle}.users-table tbody tr{height:43px}.users-table tbody tr:hover{background:#f8fbff}
.user-person{display:flex;align-items:center;gap:8px;color:#172943;font-weight:700}.user-avatar{display:grid;place-items:center;flex:0 0 32px;width:32px;height:32px;border-radius:50%;background:#dceaff;color:#24558e;font-size:10px;font-weight:750}.user-avatar.green{background:#ddf7eb;color:#13815b}.user-avatar.purple{background:#eee4ff;color:#7541be}.user-avatar.orange{background:#fff0d7;color:#a65d00}.user-title{display:block;margin-top:2px;color:#71819b;font-size:9px;font-weight:400}.user-email{color:#0866f5!important}.user-role,.user-status{display:inline-flex;align-items:center;padding:5px 8px;border-radius:6px;font-size:9px;font-weight:700}.role-administrator{background:#ffe7e9;color:#d22e3d}.role-doctor,.role-staff{background:#e5f1ff;color:#1767cb}.role-nurse{background:#f0e9ff;color:#7040c6}.role-receptionist{background:#e0f8ee;color:#078451}.user-status.active{background:#def8ed;color:#087b4b}.user-status.inactive{background:#ffe7e9;color:#c92f3b}.user-last-login{line-height:1.5}.user-last-login span{display:block;color:#71819b}
.user-actions{display:flex;gap:5px}.user-action{display:grid;place-items:center;width:31px;height:31px;padding:0;border:0;border-radius:8px;background:#f0f4f9;color:#344c70;cursor:pointer}.user-action:hover{background:#e1edff;color:var(--u-blue)}.user-action.delete{background:#fff0f2;color:#e52f42}.user-action.delete:hover{background:#ffe0e5}.user-action svg{width:15px;height:15px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.users-empty{display:none;padding:26px;color:#71819b;font-size:12px;text-align:center}.users-table-footer{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:13px 16px;border-top:1px solid var(--u-line);color:#71819b;font-size:10px}.users-pagination{display:flex;gap:6px}.users-page-btn{display:grid;place-items:center;min-width:36px;height:36px;padding:0 9px;border:1px solid var(--u-line);border-radius:7px;background:#fff;color:#344c70;cursor:pointer;font-size:11px}.users-page-btn.active{border-color:var(--u-blue);background:var(--u-blue);color:#fff}.users-page-btn:disabled{opacity:.45;cursor:default}
.users-side{display:grid;gap:13px}.users-side-card{padding:15px}.users-side-card h3{margin:0;font-size:13px;font-weight:800}.users-donut{display:grid;place-items:center;width:145px;height:145px;margin:18px auto 14px;border-radius:50%;background:conic-gradient(#f05263 0 12%,#fff 12% 12.6%,#1677f5 12.6% 37.6%,#fff 37.6% 38.2%,#a065f2 38.2% 63.2%,#fff 63.2% 63.8%,#47b98b 63.8% 88.8%,#fff 88.8% 89.4%,#ffb75a 89.4% 100%)}.users-donut-center{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;width:97px;height:97px;border-radius:50%;background:#fff}.users-donut-center strong{font-size:20px}.users-donut-center span{color:#71819b;font-size:10px}.users-legend{display:grid;gap:9px}.users-legend-row{display:flex;justify-content:space-between;align-items:center;gap:8px;color:#344b6c;font-size:10px}.users-legend-name{display:flex;align-items:center;gap:8px}.users-legend-dot{width:10px;height:10px;border-radius:3px}
.users-side-title{display:flex;align-items:center;justify-content:space-between;gap:8px}.users-side-link{padding:0;border:0;background:transparent;color:var(--u-blue);font-size:9px;font-weight:700;cursor:pointer}.recent-user{display:flex;align-items:center;gap:9px;padding:12px 0;border-bottom:1px solid #edf1f6}.recent-user:last-child{padding-bottom:0;border-bottom:0}.recent-user-copy{flex:1;min-width:0}.recent-user-copy strong{display:block;color:#182943;font-size:10px}.recent-user-copy span{display:block;margin-top:3px;color:#71819b;font-size:9px}.recent-indicator{width:8px;height:8px;border-radius:50%;background:#08a96e;flex:none}
.quick-action{display:flex;align-items:center;width:100%;gap:8px;padding:7px 0;border:0;border-top:1px solid #edf1f6;border-radius:0;background:transparent;color:inherit;text-align:left;cursor:pointer}.users-side-card>h3+.quick-action{margin-top:9px}.quick-action:hover{background:#f8fbff}.quick-action:hover .quick-action-copy strong{color:var(--u-blue)}.quick-icon{display:grid;place-items:center;flex:0 0 30px;width:30px;height:30px;border-radius:8px;background:#e5f2ff;color:#0876ff}.quick-icon svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.quick-action-copy{flex:1;min-width:0}.quick-action-copy strong{display:block;font-size:9px}.quick-action-copy span{display:block;margin-top:2px;color:#71819b;font-size:8px}.quick-arrow{color:#607b99;font-size:16px}
.user-modal{display:none;position:fixed;inset:0;z-index:100;align-items:center;justify-content:center;padding:18px;background:#09243f4d}.user-modal.open{display:flex}.user-modal-card{width:min(420px,100%);max-height:92vh;overflow:auto;border:1px solid #e5edf5;border-radius:14px;background:#fff;box-shadow:0 24px 80px #071f3740}.user-modal-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:16px 19px 10px}.user-modal-head h2{margin:0;font-size:16px;font-weight:800}.user-modal-head p{margin:4px 0 0;color:#71819b;font-size:10px}.user-modal-close{display:grid;place-items:center;width:29px;height:29px;border:0;border-radius:7px;background:#f0f4f9;color:#425977;font-size:19px;cursor:pointer}.user-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:10px 12px;padding:8px 19px 13px}.user-form-field{display:grid;gap:5px;min-width:0}.user-form-field.full{grid-column:1/-1}.user-form-field label{color:#344d72;font-size:10px;font-weight:700}.user-form-field .required{color:#e52f42}.user-form-field .field{width:100%;min-width:0;height:35px;border-radius:6px;font-size:10px}.password-wrap{position:relative}.password-wrap .field{padding-right:38px}.password-toggle{position:absolute;top:0;right:2px;display:grid;place-items:center;width:33px;height:35px;border:0;background:transparent;color:#647796;cursor:pointer}.password-toggle svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.7}.user-demo-note{padding:0 19px 10px;color:#8190a0;font-size:9px;line-height:1.45}.user-modal-actions{display:flex;justify-content:flex-end;gap:9px;padding:0 19px 16px}.user-modal-actions .btn{min-width:105px;padding:9px 13px;font-size:10px}.users-toast{display:none;position:fixed;right:20px;bottom:20px;z-index:120;max-width:calc(100vw - 40px);padding:12px 16px;border-radius:9px;background:#103e30;color:white;box-shadow:0 12px 40px #0002;font-size:11px}.users-toast.show{display:block}.user-details{padding:8px 19px 20px;color:#52657a;font-size:11px;line-height:1.8;overflow-wrap:anywhere}
body.dark-mode .users-page{color:#e3edf8}body.dark-mode .users-page .heading h1,body.dark-mode .users-panel-head h2,body.dark-mode .users-side-card h3,body.dark-mode .users-stat-value,body.dark-mode .user-person,body.dark-mode .user-modal-head h2{color:#edf5ff}body.dark-mode .users-stat,body.dark-mode .users-filters,body.dark-mode .users-panel,body.dark-mode .users-side-card,body.dark-mode .user-modal-card{border-color:#293e56;background:#182a40;box-shadow:none}body.dark-mode .users-stat.blue{background:#172c45}body.dark-mode .users-stat.green{background:#173328}body.dark-mode .users-stat.purple{background:#2a2040}body.dark-mode .users-stat.orange{background:#382b19}body.dark-mode .users-page .field{border-color:#324861;background:#13253a;color:#e3edf8}body.dark-mode .users-table th{background:#20344c;color:#c5d5e7}body.dark-mode .users-table td,body.dark-mode .users-table-footer{border-color:#2b4058;color:#c5d5e7}body.dark-mode .users-table tbody tr:hover,body.dark-mode .quick-action:hover{background:#1d324a}body.dark-mode .users-panel-head p,body.dark-mode .users-stat-foot,body.dark-mode .users-filter-field label,body.dark-mode .user-title,body.dark-mode .quick-action-copy span,body.dark-mode .user-demo-note{color:#a9bbd0}body.dark-mode .users-donut-center{background:#182a40}body.dark-mode .users-legend-row,body.dark-mode .user-modal-head p,body.dark-mode .user-details{color:#bdcddd}body.dark-mode .user-action,body.dark-mode .user-modal-close{background:#243a54;color:#d4e1ef}
@media(max-width:1250px){.users-layout{grid-template-columns:minmax(0,1fr) 210px}.users-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.users-filters{grid-template-columns:repeat(3,minmax(0,1fr))}.users-filter-search{grid-column:span 2}}
@media(max-width:1000px){.users-layout{grid-template-columns:1fr}.users-side{grid-template-columns:repeat(2,minmax(0,1fr))}.users-distribution{grid-row:span 2}}
@media(max-width:700px){.users-page .heading{align-items:flex-start}.users-page .heading h1{font-size:24px}.users-page .heading p{max-width:270px;line-height:1.5}.users-page .add-user-btn{padding:10px;font-size:10px}.users-stats{gap:9px}.users-stat{gap:8px;min-height:108px;padding:10px}.users-stat-icon{width:39px;height:39px;flex-basis:39px}.users-stat-icon svg{width:20px;height:20px}.users-stat-value{font-size:19px}.users-stat-foot{font-size:8px;white-space:normal}.users-filters{grid-template-columns:1fr 1fr}.users-filter-search{grid-column:1/-1}.users-filter-button{width:100%;padding:0 8px}.users-side{grid-template-columns:1fr}.users-distribution{grid-row:auto}.users-table-footer{align-items:flex-start;flex-direction:column}.user-modal-card{max-height:calc(100dvh - 24px)}}
@media(max-width:430px){.users-stats{grid-template-columns:1fr 1fr}.users-stat{display:block}.users-stat-icon{margin-bottom:8px}.users-filters{grid-template-columns:1fr}.users-filter-search{grid-column:auto}.user-form-grid{grid-template-columns:1fr}.user-form-field.full{grid-column:auto}}
</style>
</head>
<body>
@include('layouts.dashboard-shell-start')
<div class="sc-content">
<div class="users-page">
    <div class="heading">
        <div><h1>{{ __('ui.users.title') }}</h1><p>{{ __('remaining.users.description') }}</p></div>
        <button class="btn btn-primary add-user-btn" id="openUserModal" type="button"><span aria-hidden="true">＋</span> {{ __('remaining.users.add') }}</button>
    </div>

    <div class="users-layout">
        <section class="users-main">
            <section class="users-stats" aria-label="{{ __('remaining.users.statistics') }}">
                <article class="users-stat blue"><span class="users-stat-icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20c.7-3.5 2.7-5 6-5s5.3 1.5 6 5M14 16c3-.1 5.2 1.2 6 4"/></svg></span><div class="users-stat-copy"><span class="users-stat-label">{{ __( 'remaining.users.total_users' ) }}</span><strong class="users-stat-value" id="totalUsers">{{ $totalUsers }}</strong><div class="users-stat-foot"><span>{{ __( 'remaining.users.all_system_users' ) }}</span><span class="users-trend">↑ 14%</span></div></div></article>
                <article class="users-stat green"><span class="users-stat-icon"><svg viewBox="0 0 24 24"><path d="M12 3 20 6v5c0 5-3.2 8.5-8 10-4.8-1.5-8-5-8-10V6z"/><path d="m8.5 12 2.3 2.3 4.8-5"/></svg></span><div class="users-stat-copy"><span class="users-stat-label">{{ __( 'remaining.users.active_users' ) }}</span><strong class="users-stat-value" id="activeUsers">{{ $activeUsers }}</strong><div class="users-stat-foot"><span>{{ __( 'remaining.users.currently_active' ) }}</span><span class="users-trend">↑ 17%</span></div></div></article>
                <article class="users-stat purple"><span class="users-stat-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3"/><circle cx="5" cy="10" r="2"/><circle cx="19" cy="10" r="2"/><path d="M6 20c.3-3.1 2.1-5 6-5s5.7 1.9 6 5M2 19c.2-2.3 1.2-3.5 3-4M22 19c-.2-2.3-1.2-3.5-3-4"/></svg></span><div class="users-stat-copy"><span class="users-stat-label">{{ __('remaining.users.total_roles') }}</span><strong class="users-stat-value">{{ $roleCounts->count() }}</strong><div class="users-stat-foot"><span>{{ __('remaining.users.system_roles') }}</span><span class="users-trend neutral">↑ 0%</span></div></div></article>
                <article class="users-stat orange"><span class="users-stat-icon"><svg viewBox="0 0 24 24"><circle cx="15" cy="9" r="6"/><path d="m11 13-7 7v-4l4-4m5-7h.01"/></svg></span><div class="users-stat-copy"><span class="users-stat-label">{{ __('remaining.users.permissions') }}</span><strong class="users-stat-value">—</strong><div class="users-stat-foot"><span>{{ __('remaining.users.system_permissions') }}</span><span class="users-trend">↑ 6%</span></div></div></article>
            </section>

            <section class="users-filters" aria-label="{{ __( 'remaining.users.filter_users' ) }}">
                <div class="users-filter-field users-filter-search"><label for="userSearch">{{ __('ui.common.search') }}</label><input class="field" id="userSearch" type="search" placeholder="{{ __('remaining.users.search') }}"></div>
                <div class="users-filter-field"><label for="userRoleFilter">{{ __('remaining.users.role') }}</label><select class="field" id="userRoleFilter"><option value="">{{ __('remaining.users.all_roles') }}</option>@foreach(['administrator','doctor','nurse','receptionist','staff'] as $roleOption)<option value="{{ $roleOption }}">{{ __('remaining.users.'.$roleOption) }}</option>@endforeach</select></div>
                <div class="users-filter-field"><label for="userStatusFilter">{{ __('remaining.users.status') }}</label><select class="field" id="userStatusFilter"><option value="">{{ __('remaining.users.all_status') }}</option><option value="active">{{ __('remaining.users.active') }}</option><option value="inactive">{{ __('remaining.users.inactive') }}</option></select></div>
                <button class="btn btn-primary users-filter-button" id="filterUsers" type="button">{{ __('ui.common.filter') }}</button><button class="btn users-filter-button users-reset" id="resetUsers" type="button">{{ __('ui.common.reset') }}</button>
            </section>

            <section class="users-panel">
                <div class="users-panel-head"><h2>{{ __('remaining.users.list') }}</h2><p>{{ __('remaining.users.list_help') }}</p><small class="users-demo-label">{{ __('remaining.users.saved_accounts') }}</small></div>
                <div class="users-table-wrap"><table class="users-table" id="usersTable"><thead><tr><th>#</th><th>{{ __( 'remaining.users.name' ) }}</th><th>{{ __( 'remaining.users.email' ) }}</th><th>{{ __( 'remaining.users.role' ) }}</th><th>{{ __('remaining.users.last_login') }}</th><th>{{ __( 'remaining.users.status' ) }}</th><th>{{ __('ui.common.actions') }}</th></tr></thead><tbody>
@forelse($users as $user)
<tr data-id="{{ $user->id }}" data-name="{{ e($user->name) }}" data-email="{{ e($user->email) }}" data-role="{{ $user->role }}" data-role-label="{{ __('remaining.users.'.$user->role) }}" data-role-value="{{ $user->role }}" data-status="{{ $user->status }}" data-status-label="{{ __('remaining.users.'.$user->status) }}" data-status-value="{{ $user->status }}" data-last-login="{{ $user->last_login_at?->locale(app()->getLocale())->translatedFormat('MMM d, y h:mm A') ?? __('remaining.users.never') }}"><td>{{ $loop->iteration }}</td><td><div class="user-person"><span class="user-avatar">{{ strtoupper(substr($user->name,0,2)) }}</span><span>{{ $user->name }}<span class="user-title">{{ __('remaining.users.'.$user->role) }}</span></span></div></td><td class="user-email">{{ $user->email }}</td><td><span class="user-role role-{{ $user->role }}">{{ __('remaining.users.'.$user->role) }}</span></td><td class="user-last-login">{{ $user->last_login_at?->locale(app()->getLocale())->translatedFormat('MMM d, y') ?? __('remaining.users.never') }}<span>{{ $user->last_login_at?->locale(app()->getLocale())->translatedFormat('h:mm A') ?? '' }}</span></td><td><span class="user-status {{ $user->status }}">{{ __('remaining.users.'.$user->status) }}</span></td><td><div class="user-actions"><button class="user-action" type="button" data-view aria-label="{{ __('remaining.users.view') }} {{ e($user->name) }}" title="{{ __('remaining.users.view') }}">◉</button><button class="user-action" type="button" data-edit aria-label="{{ __('remaining.users.edit') }} {{ e($user->name) }}" title="{{ __('remaining.users.edit') }}">✎</button><form method="post" action="{{ route('users.destroy',$user) }}" onsubmit="return confirm('{{ __('remaining.users.delete_confirm') }}')">@csrf @method('DELETE')<button class="user-action delete" type="submit" aria-label="{{ __('remaining.users.delete') }} {{ e($user->name) }}" title="{{ __('remaining.users.delete') }}">×</button></form></div></td></tr>
@empty
@endforelse
</tbody></table><div class="users-empty" id="usersEmpty">{{ __('remaining.users.empty') }}</div></div>
                <div class="users-table-footer"><span id="usersCount"></span><div class="users-pagination" id="usersPagination"></div></div>
            </section>
        </section>

        
<aside class="users-side">

    {{-- {{ __('remaining.users.distribution') }}: live database data --}}
    <section class="users-side-card users-distribution">
        <h3>{{ __('remaining.users.distribution') }}</h3>

        <div
            class="users-donut"
            role="img"
            aria-label="{{ $roleChartLabel }}"
            style="background: {{ $roleChartBackground }};"
        >
            <div class="users-donut-center">
                <strong>{{ $totalUsers }}</strong>
                <span>{{ __( 'remaining.users.total' ) }}</span>
            </div>
        </div>

        <div class="users-legend">
            @foreach ($roleStats as $roleStat)
                <div class="users-legend-row">
                    <span class="users-legend-name">
                        <i
                            class="users-legend-dot"
                            style="background: {{ $roleStat['color'] }};"
                        ></i>
                        {{ $roleStat['label'] }}
                    </span>

                    <span>{{ $roleStat['percentage'] }}%</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Recent Users Added: live database data --}}
    <section class="users-side-card">
        <div class="users-side-title">
            <h3>{{ __( 'remaining.users.recent_added' ) }}</h3>
            <a href="{{ route('users.index') }}" class="users-side-link">
                {{ __( 'remaining.users.view_all' ) }} →
            </a>
        </div>

        @forelse ($recentUsers as $recentUser)
            @php
                $avatarColors = [
                    'administrator' => '',
                    'doctor' => 'orange',
                    'nurse' => 'purple',
                    'receptionist' => 'green',
                    'staff' => 'orange',
                ];

                $avatarClass = $avatarColors[$recentUser->role] ?? '';

                $initials = collect(explode(' ', trim($recentUser->name)))
                    ->filter()
                    ->take(2)
                    ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                    ->implode('');
            @endphp

            <div class="recent-user">
                <span class="user-avatar {{ $avatarClass }}">
                    {{ $initials ?: '?' }}
                </span>

                <div class="recent-user-copy">
                    <strong>{{ $recentUser->name }}</strong>
                    <span>
                        {{ __('remaining.users.'.$recentUser->role) }}
                        ·
                        {{ $recentUser->created_at
                            ? $recentUser->created_at->locale(app()->getLocale())->translatedFormat('MMM d, y')
                            : __('remaining.users.date_unavailable') }}
                    </span>
                </div>

                <i
                    class="recent-indicator"
                    title="{{ __('remaining.users.'.$recentUser->status) }}"
                    style="{{ $recentUser->status === 'active'
                        ? ''
                        : 'background:#e05260;' }}"
                ></i>
            </div>
        @empty
            <p style="color:#71819b;font-size:11px;margin-top:14px;">
                {{ __( 'remaining.users.no_users_added' ) }}
            </p>
        @endforelse
    </section>

    {{-- Quick Actions: original design retained --}}
    <section class="users-side-card">
        <h3>{{ __( 'remaining.users.quick_actions' ) }}</h3>

        <button
            class="quick-action"
            type="button"
            data-demo="{{ __('remaining.users.role_management_unavailable') }}"
        >
            <span class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="m19 13.5 1.3 1-.9 1.6-1.6-.4a6.7 6.7 0 0 1-1.2.7l-.3 1.6h-1.9l-.4-1.6a6.7 6.7 0 0 1-1.2-.7l-1.6.4-.9-1.6 1.3-1a6.4 6.4 0 0 1 0-1.4l-1.3-1 .9-1.6 1.6.4a6.7 6.7 0 0 1 1.2-.7l.4-1.6h1.9l.3 1.6a6.7 6.7 0 0 1 1.2.7l1.6-.4.9 1.6-1.3 1a6.4 6.4 0 0 1 0 1.4Z"/>
                </svg>
            </span>

            <span class="quick-action-copy">
                <strong>{{ __( 'remaining.users.manage_roles' ) }}</strong>
                <span>{{ __( 'remaining.users.manage_roles_help' ) }}</span>
            </span>

            <span class="quick-arrow">›</span>
        </button>

        <button
            class="quick-action"
            type="button"
            data-demo="{{ __('remaining.users.permission_management_unavailable') }}"
        >
            <span class="quick-icon">
                <svg viewBox="0 0 24 24">
                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                    <path d="M8 10V7a4 4 0 1 1 8 0v3m-4 4v3"/>
                </svg>
            </span>

            <span class="quick-action-copy">
                <strong>{{ __('remaining.users.manage_permissions') }}</strong>
                <span>{{ __( 'remaining.users.manage_permissions_help' ) }}</span>
            </span>

            <span class="quick-arrow">›</span>
        </button>
    </section>

</aside>

    </div>

    <div class="user-modal" id="userModal" role="dialog" aria-modal="true" aria-labelledby="userModalTitle" aria-hidden="true"><div class="user-modal-card"><div class="user-modal-head"><div><h2 id="userModalTitle">{{ __('remaining.users.add') }}</h2><p>{{ __('remaining.users.create_help') }}</p></div><button class="user-modal-close" type="button" data-close-user-modal aria-label="{{ __( 'remaining.users.close' ) }}">×</button></div>
        <form id="userForm" method="post" action="{{ route('users.store') }}">@csrf<input type="hidden" name="_method" id="userMethod" value="POST"><div class="user-form-grid">
            <div class="user-form-field full"><label for="newUserName">{{ __( 'remaining.users.full_name' ) }} <span class="required">*</span></label><input class="field" id="newUserName" name="name" type="text" placeholder="{{ __( 'remaining.users.enter_full_name' ) }}" required autocomplete="name"></div>
            <div class="user-form-field full"><label for="newUserEmail">{{ __( 'remaining.users.email' ) }} <span class="required">*</span></label><input class="field" id="newUserEmail" name="email" type="email" placeholder="{{ __( 'remaining.users.enter_email' ) }}" required autocomplete="email"></div>
            <div class="user-form-field full"><label for="newUserPassword">{{ __( 'remaining.users.password' ) }} <span class="required">*</span></label><div class="password-wrap"><input class="field" id="newUserPassword" name="password" type="password" placeholder="{{ __( 'remaining.users.enter_password' ) }}" required minlength="8" autocomplete="new-password"><button class="password-toggle" id="togglePassword" type="button" aria-label="{{ __( 'remaining.users.show_password' ) }}"><svg viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div>
            <div class="user-form-field full"><label for="newUserPasswordConfirmation">{{ __( 'remaining.users.confirm_password' ) }}</label><input class="field" id="newUserPasswordConfirmation" name="password_confirmation" type="password" autocomplete="new-password"></div><div class="user-form-field"><label for="newUserRole">{{ __( 'remaining.users.role' ) }} <span class="required">*</span></label><select class="field" id="newUserRole" name="role" required><option value="">{{ __( 'remaining.users.select_role' ) }}</option><option value="administrator">{{ __( 'remaining.users.administrator' ) }}</option><option value="doctor">{{ __( 'remaining.users.doctor' ) }}</option><option value="nurse">{{ __( 'remaining.users.nurse' ) }}</option><option value="receptionist">{{ __( 'remaining.users.receptionist' ) }}</option><option value="staff">{{ __( 'remaining.users.staff' ) }}</option></select></div>
            <div class="user-form-field"><label for="newUserStatus">{{ __( 'remaining.users.status' ) }} <span class="required">*</span></label><select class="field" id="newUserStatus" name="status" required><option value="active">{{ __( 'remaining.users.active' ) }}</option><option value="inactive">{{ __( 'remaining.users.inactive' ) }}</option></select></div>
        </div><div class="user-demo-note">{{ __( 'remaining.users.password_note' ) }}</div><div class="user-modal-actions"><button class="btn btn-light" type="button" data-close-user-modal>{{ __('ui.common.cancel') }}</button><button class="btn btn-primary" type="submit">{{ __( 'remaining.users.save_user' ) }}</button></div></form>
    </div></div>
    <div class="user-modal" id="userDetailsModal" role="dialog" aria-modal="true" aria-labelledby="userDetailsTitle" aria-hidden="true"><div class="user-modal-card"><div class="user-modal-head"><h2 id="userDetailsTitle">{{ __( 'remaining.users.details' ) }}</h2><button class="user-modal-close" type="button" data-close-user-modal aria-label="{{ __( 'remaining.users.close' ) }}">×</button></div><div class="user-details" id="userDetails"></div></div></div>
    <div class="users-toast" id="usersToast" role="status" aria-live="polite"></div>
</div>
<script>
(() => {
    const page = document.querySelector('.users-page');
    if (!page) return;
    const body = page.querySelector('#usersTable tbody');
    const search = page.querySelector('#userSearch');
    const role = page.querySelector('#userRoleFilter');
    const status = page.querySelector('#userStatusFilter');
    const pagination = page.querySelector('#usersPagination');
    const count = page.querySelector('#usersCount');
    const empty = page.querySelector('#usersEmpty');
    const modal = page.querySelector('#userModal');
    const detailsModal = page.querySelector('#userDetailsModal');
    const form = page.querySelector('#userForm');
    const toast = page.querySelector('#usersToast');
    const pageSize = 8;
    let currentPage = 1;
    let toastTimer;

    function notify(message) {
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 3000);
    }
    function closeModals() {
        [modal, detailsModal].forEach(item => { item.classList.remove('open'); item.setAttribute('aria-hidden', 'true'); });
        document.body.style.overflow = '';
    }
    function openModal(item) {
        closeModals();
        item.classList.add('open');
        item.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        const focus = item.querySelector('input,select,button');
        if (focus) setTimeout(() => focus.focus(), 20);
    }
    page.querySelector('#openUserModal').addEventListener('click', () => openModal(modal));
    page.querySelectorAll('[data-close-user-modal]').forEach(button => button.addEventListener('click', closeModals));
    [modal, detailsModal].forEach(item => item.addEventListener('click', event => { if (event.target === item) closeModals(); }));
    document.addEventListener('keydown', event => { if (event.key === 'Escape') closeModals(); });
    page.querySelector('#togglePassword').addEventListener('click', event => {
        const input = page.querySelector('#newUserPassword');
        const showing = input.type === 'password';
        input.type = showing ? 'text' : 'password';
        event.currentTarget.setAttribute('aria-label', showing ? @json(__('remaining.users.hide_password')) : @json(__('remaining.users.show_password')));
    });

    function filteredRows() {
        const query = search.value.trim().toLowerCase();
        return [...body.querySelectorAll('tr')].filter(row =>
            row.innerText.toLowerCase().includes(query) &&
            (!role.value || row.dataset.role === role.value) &&
            (!status.value || row.dataset.status === status.value)
        );
    }
    function paginationButton(label, target, disabled, active, ariaLabel) {
        const button = document.createElement('button');
        button.type = 'button'; button.className = `users-page-btn${active ? ' active' : ''}`;
        button.textContent = label; button.disabled = disabled; button.setAttribute('aria-label', ariaLabel);
        if (active) button.setAttribute('aria-current', 'page');
        button.addEventListener('click', () => { currentPage = target; render(); });
        return button;
    }
    function render() {
        const rows = filteredRows();
        const pageCount = Math.ceil(rows.length / pageSize);
        currentPage = Math.max(1, Math.min(currentPage, pageCount || 1));
        const start = (currentPage - 1) * pageSize;
        const visible = new Set(rows.slice(start, start + pageSize));
        [...body.querySelectorAll('tr')].forEach(row => { row.hidden = !visible.has(row); if (visible.has(row)) row.cells[0].textContent = String(rows.indexOf(row) + 1); });
        empty.style.display = rows.length ? 'none' : 'block';
        count.textContent = rows.length ? {{ \Illuminate\Support\Js::from(__('remaining.users.showing_count', ['start' => ':start', 'end' => ':end', 'total' => ':total'])) }}.replace(':start', start + 1).replace(':end', Math.min(start + pageSize, rows.length)).replace(':total', rows.length) : {{ \Illuminate\Support\Js::from(__('remaining.users.no_filter_matches')) }};
        pagination.replaceChildren();
        pagination.append(paginationButton('‹', Math.max(1, currentPage - 1), currentPage <= 1 || !pageCount, false, @json(__('remaining.users.previous_page'))));
        for (let number = 1; number <= pageCount; number++) pagination.append(paginationButton(String(number), number, false, number === currentPage, @json(__('remaining.users.page_number', ['number' => ':number'])).replace(':number', number)));
        pagination.append(paginationButton('›', Math.min(pageCount, currentPage + 1), !pageCount || currentPage >= pageCount, false, @json(__('remaining.users.next_page'))));
    }
    [search, role, status].forEach(control => {
        control.addEventListener('input', () => { currentPage = 1; render(); });
        control.addEventListener('change', () => { currentPage = 1; render(); });
    });
    page.querySelector('#filterUsers').addEventListener('click', render);
    page.querySelector('#resetUsers').addEventListener('click', () => { search.value = ''; role.value = ''; status.value = ''; currentPage = 1; render(); });

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, char => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;' })[char]);
    }
    function slug(value) { return value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''); }
    function actionButtons(name) {
        const safe = escapeHtml(name);
        const viewText = @json(__('remaining.users.view'));
        const editText = @json(__('remaining.users.edit'));
        const deleteText = @json(__('remaining.users.delete'));
        return `<div class="user-actions"><button class="user-action" type="button" data-view aria-label="${viewText} ${safe}" title="${viewText}"><svg viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button><button class="user-action" type="button" data-edit aria-label="${editText} ${safe}" title="${editText}"><svg viewBox="0 0 24 24"><path d="m14 6 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15Z"/></svg></button><button class="user-action delete" type="button" data-delete aria-label="${deleteText} ${safe}" title="${deleteText}"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3m-9 0 1 13h10l1-13M10 11v5m4-5v5"/></svg></button></div>`;
    }
    body.addEventListener('click', event => {
        const button = event.target.closest('button[data-view],button[data-edit]');
        const row = button?.closest('tr'); if (!row) return;
        if (button.hasAttribute('data-view')) {
            page.querySelector('#userDetails').innerHTML = `<strong>${@json(__('remaining.users.name'))}:</strong> ${escapeHtml(row.dataset.name)}<br><strong>${@json(__('remaining.users.email'))}:</strong> ${escapeHtml(row.dataset.email)}<br><strong>${@json(__('remaining.users.role'))}:</strong> ${escapeHtml(row.dataset.roleLabel)}<br><strong>${@json(__('remaining.users.last_login'))}:</strong> ${escapeHtml(row.dataset.lastLogin)}<br><strong>${@json(__('remaining.users.status'))}:</strong> ${escapeHtml(row.dataset.statusLabel)}`;
            openModal(detailsModal); return;
        }
        form.action = `/users/${row.dataset.id}`;
        page.querySelector('#userMethod').value = 'PUT';
        page.querySelector('#userModalTitle').textContent = @json(__('remaining.users.edit_user'));
        page.querySelector('#newUserName').value = row.dataset.name;
        page.querySelector('#newUserEmail').value = row.dataset.email;
        page.querySelector('#newUserRole').value = row.dataset.roleValue;
        page.querySelector('#newUserStatus').value = row.dataset.statusValue;
        const password = page.querySelector('#newUserPassword'); password.required = false; password.value = ''; page.querySelector('#newUserPasswordConfirmation').value = '';
        openModal(modal);
    });    render();
})();
</script>
</div>
</main>
</div>
<script>
(()=>{
    const sidebar=document.getElementById('scSidebar'),overlay=document.getElementById('scOverlay'),menu=document.getElementById('scMobileToggle');
    menu?.addEventListener('click',()=>{sidebar?.classList.add('open');overlay?.classList.add('open');document.body.style.overflow='hidden'});
    const closeMenu=()=>{sidebar?.classList.remove('open');overlay?.classList.remove('open');document.body.style.overflow=''};
    overlay?.addEventListener('click',closeMenu);window.addEventListener('resize',()=>{if(innerWidth>850)closeMenu()});
    const themeButton=document.querySelector('.sc-top-icon'),themeKey='smilecare_dark_mode';
    const darkModeLabel=@json(__('ui.navigation.dark_mode')),lightModeLabel=@json(__('ui.navigation.light_mode'));
    if(localStorage.getItem(themeKey)==='enabled')document.body.classList.add('dark-mode');
    themeButton?.setAttribute('aria-label',document.body.classList.contains('dark-mode')?lightModeLabel:darkModeLabel);
    themeButton?.addEventListener('click',()=>{const dark=document.body.classList.toggle('dark-mode');localStorage.setItem(themeKey,dark?'enabled':'disabled');themeButton.setAttribute('aria-label',dark?lightModeLabel:darkModeLabel)});
})();
</script>
</body>
</html>
