{{-- resources/views/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ in_array(app()->getLocale(), ['ps', 'fa'], true) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ __('ui.dashboard.title') }} · SmileCare Dental Clinic</title>

    @include('layouts.dashboard-styles')
    <style>
        .sc-history-dialog {
            width: min(760px, calc(100vw - 32px)); max-width: none; max-height: calc(100vh - 40px);
            padding: 0; border: 1px solid #e6edf3; border-radius: 12px; background: #fff;
            color: #112b46; box-shadow: 0 18px 60px rgba(9, 35, 60, .25); overflow: auto;
        }
        .sc-history-dialog::backdrop { background: rgba(7, 25, 43, .58); backdrop-filter: blur(2px); }
        .sc-history-dialog .sc-history-card { margin: 0; border: 0; box-shadow: none; }
        .sc-history-dialog-head { position: sticky; top: 0; z-index: 2; background: inherit; }
        .sc-history-close {
            display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px;
            border: 1px solid #e0e8f0; border-radius: 8px; background: transparent; color: #52657a;
            cursor: pointer;
        }
        .sc-history-close svg { width: 17px; height: 17px; }
        .sc-history-new, .sc-history-pagination a {
            color: #fff; background: #0866e9; border-radius: 8px; padding: 9px 13px;
            font-size: 13px; font-weight: 600; text-decoration: none;
        }
        .sc-history-tabs { display: flex; gap: 8px; padding: 0 20px 14px; overflow-x: auto; }
        .sc-history-tabs a {
            color: #58718e; background: #f3f7fb; border-radius: 7px; padding: 8px 12px;
            font-size: 13px; text-decoration: none; white-space: nowrap;
        }
        .sc-history-tabs a.active { color: #fff; background: #0866e9; }
        .sc-history-row {
            display: grid; grid-template-columns: minmax(0, 1fr) 160px auto; align-items: center;
            gap: 16px; padding: 14px 20px; border-top: 1px solid #e8eef5;
        }
        .sc-history-main, .sc-history-datetime { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
        .sc-history-main strong, .sc-history-datetime strong { color: #102b49; font-size: 14px; }
        .sc-history-main span, .sc-history-datetime span, .sc-history-empty, .sc-history-pagination span {
            color: #73869d; font-size: 12px;
        }
        .sc-history-pagination { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 14px 20px; }
        .sc-history-pagination div { display: flex; gap: 8px; }
        .sc-history-pagination a { padding: 7px 10px; }
        .sc-history-empty { margin: 0; padding: 20px; text-align: center; }
        body.dark-mode .sc-history-tabs a { color: #c1cede; background: #24364b; }
        body.dark-mode .sc-history-tabs a.active { color: #fff; background: #0866e9; }
        body.dark-mode .sc-history-row { border-color: #34465b; }
        body.dark-mode .sc-history-main strong, body.dark-mode .sc-history-datetime strong { color: #edf4fb; }
        body.dark-mode .sc-history-main span, body.dark-mode .sc-history-datetime span,
        body.dark-mode .sc-history-empty, body.dark-mode .sc-history-pagination span { color: #aebdd0; }
        body.dark-mode .sc-history-dialog { background: #12263a; color: #e8f1f7; border-color: #34465b; }
        body.dark-mode .sc-history-close { color: #d6e1ee; border-color: #42566c; }
        .sc-financial-grid {
            display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 8px; margin: 10px 0;
        }
        .sc-financial-card {
            min-width: 0; min-height: 119px; padding: 10px; border: 1px solid rgba(0, 0, 0, .035);
            border-radius: 9px; box-sizing: border-box;
        }
        .sc-financial-card.blue { background: #eaf5ff; }
        .sc-financial-card.pink { background: #fff0f3; }
        .sc-financial-card.green { background: #e9faf5; }
        .sc-financial-card.purple { background: #f2efff; }
        .sc-financial-top { display: flex; align-items: center; gap: 8px; min-height: 31px; }
        .sc-financial-icon {
            display: inline-flex; align-items: center; justify-content: center; width: 31px; height: 31px;
            flex: 0 0 31px; border-radius: 10px;
        }
        .sc-financial-icon svg { width: 17px; height: 17px; }
        .sc-financial-card.blue .sc-financial-icon { color: #1475d1; background: #d7ecff; }
        .sc-financial-card.pink .sc-financial-icon { color: #d94168; background: #ffe0e8; }
        .sc-financial-card.green .sc-financial-icon { color: #13a779; background: #d3f4e9; }
        .sc-financial-card.purple .sc-financial-icon { color: #6748d2; background: #e5dfff; }
        .sc-financial-label { min-width: 0; color: #41566b; font-size: 9px; font-weight: 700; line-height: 1.25; }
        .sc-financial-value {
            margin: 9px 0 5px; color: #102b45; direction: ltr; font-size: clamp(13px, 1.35vw, 18px);
            font-weight: 800; line-height: 1.15; overflow: hidden; text-align: left; text-overflow: ellipsis;
            white-space: nowrap; unicode-bidi: isolate;
        }
        .sc-financial-comparison { min-height: 11px; font-size: 8px; font-weight: 700; }
        .sc-financial-comparison.positive { color: #07855e; }
        .sc-financial-comparison.negative { color: #c83d5d; }
        .sc-financial-comparison.neutral { color: #6c7d8d; font-weight: 600; }
        .sc-financial-support { display: block; margin-top: 3px; color: #6c7d8d; font-size: 7px; line-height: 1.25; }
        body.dark-mode .sc-financial-card.blue { background: #1b3550; border-color: #2d4d6a; }
        body.dark-mode .sc-financial-card.pink { background: #452b3b; border-color: #60374d; }
        body.dark-mode .sc-financial-card.green { background: #173e3a; border-color: #285951; }
        body.dark-mode .sc-financial-card.purple { background: #332d50; border-color: #4b426e; }
        body.dark-mode .sc-financial-label, body.dark-mode .sc-financial-support { color: #c1cede; }
        body.dark-mode .sc-financial-value { color: #edf4fb; }
        body.dark-mode .sc-financial-comparison.positive { color: #65d6ad; }
        body.dark-mode .sc-financial-comparison.negative { color: #ff8ba4; }
        body.dark-mode .sc-financial-comparison.neutral { color: #b0bdcc; }
        @media (max-width: 1100px) { .sc-financial-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 650px) { .sc-financial-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 7px; } }
        @media (max-width: 430px) { .sc-financial-grid { grid-template-columns: 1fr; } }
        @media (max-width: 640px) {
            .sc-history-row { grid-template-columns: minmax(0, 1fr) auto; gap: 10px; }
            .sc-history-datetime { grid-column: 1; }
            .sc-history-row .sc-status { grid-column: 2; grid-row: 1 / span 2; }
            .sc-history-card > .sc-card-header { gap: 10px; }
            .sc-history-new { white-space: nowrap; }
            .sc-history-dialog { width: calc(100vw - 20px); max-height: calc(100vh - 20px); }
        }
    </style>
</head>

<body>

@include('layouts.dashboard-shell-start')

        <div class="sc-content">

            <div class="sc-dashboard-grid">

                {{-- =================================================
                     PRIMARY COLUMN
                     ================================================= --}}
                <section class="sc-primary">

                    {{-- =================================================
                         WELCOME
                         ================================================= --}}
                    <section class="sc-welcome">

                        <div class="sc-welcome-content">

                            <div class="sc-welcome-small">
                                {{ __('remaining.dashboard.welcome_back') }}
                            </div>

                            <h1 class="sc-welcome-title">
                                {{ $clinicName }}
                                <span class="sc-wave">👋</span>
                            </h1>

                            <p class="sc-welcome-description">
                                {{ __('remaining.dashboard.intro') }}
                            </p>

                            <div class="sc-date-line">

                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                                    <path d="M8 2v4M16 2v4M3 9h18"/>
                                </svg>

                                <span id="scTodayDate">{{ __('ui.dashboard.today') }}</span>

                            </div>

                        </div>

                        <div class="sc-welcome-decoration">

                            <svg
                                class="sc-tooth-hero"
                                viewBox="0 0 64 64"
                                fill="none"
                            >
                                <path
                                    d="M17 7c5 0 8 4 15 4s10-4 15-4c7 0 12 7 12 15
                                    0 10-5 16-7 24-2 7-5 11-10 11-5 0-6-7-10-7
                                    s-5 7-10 7c-5 0-8-4-10-11C10 38 5 32 5 22
                                    5 14 10 7 17 7Z"
                                    fill="#fff"
                                    stroke="#d9e9f2"
                                    stroke-width="1"
                                />
                                <path
                                    d="M20 19c3 2 6 3 12 3s9-1 12-3"
                                    stroke="#dcebf4"
                                    stroke-width="1.4"
                                />
                            </svg>

                            <svg
                                class="sc-dental-tools"
                                viewBox="0 0 160 50"
                                fill="none"
                            >
                                <path
                                    d="M5 39 116 5"
                                    stroke="#6b9cb8"
                                    stroke-width="5"
                                    stroke-linecap="round"
                                />
                                <path
                                    d="m100 9 27-5"
                                    stroke="#5a879f"
                                    stroke-width="2"
                                />
                                <ellipse
                                    cx="32"
                                    cy="35"
                                    rx="22"
                                    ry="7"
                                    transform="rotate(-18 32 35)"
                                    stroke="#6b9cb8"
                                    stroke-width="3"
                                />
                            </svg>

                            <div class="sc-hero-message">
                                {{ __('remaining.dashboard.better_care') }}<br>
                                {{ __('remaining.dashboard.healthier_smiles') }}
                            </div>

                        </div>

                    </section>

                    <section class="sc-financial-grid" aria-label="{{ __('ui.dashboard.financial_summary') }}">
                        @foreach ($financialCards as $card)
                            <article class="sc-financial-card {{ $card['tone'] }}">
                                <div class="sc-financial-top">
                                    <span class="sc-financial-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            @switch($card['icon'])
                                                @case('income')
                                                    <path d="M12 3v18M17 7.5c0-1.4-1.9-2.5-4.5-2.5S8 6.1 8 7.5 9.9 10 12.5 10s4.5 1.1 4.5 2.5-1.9 2.5-4.5 2.5S8 13.9 8 12.5"/>
                                                    @break
                                                @case('expense')
                                                    <circle cx="12" cy="12" r="8.5"/><path d="M8 12h8M12 3.5v3M12 17.5v3"/>
                                                    @break
                                                @case('profit')
                                                    <path d="M4 18V6M4 18h16M7 14l4-4 3 2 5-6M15 6h4v4"/>
                                                    @break
                                                @case('month-income')
                                                    <rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4M16 3v4M4 10h16M9 15l2 2 4-4"/>
                                                    @break
                                                @default
                                                    <rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4M16 3v4M4 10h16M9 14l2 2 4-4"/>
                                            @endswitch
                                        </svg>
                                    </span>
                                    <span class="sc-financial-label">{{ __($card['label']) }}</span>
                                </div>
                                <div class="sc-financial-value">@money(\App\Support\Money::decimal($card['amount']))</div>
                                <div class="sc-financial-comparison {{ $card['comparison']['tone'] }}">
                                    @if ($card['comparison']['status'])
                                        {{ __('ui.dashboard.'.$card['comparison']['status']) }}
                                    @else
                                        <span dir="ltr">{{ __('ui.dashboard.financial_change', ['arrow' => $card['comparison']['arrow'], 'percent' => $card['comparison']['percent']]) }}</span>
                                    @endif
                                </div>
                                <small class="sc-financial-support">{{ __($card['support']) }}</small>
                            </article>
                        @endforeach
                    </section>

{{-- =================================================
     STATISTICS
     ================================================= --}}
<section class="sc-stats">
    {{-- {{ __('ui.dashboard.total_patients') }} --}}
    <article class="sc-stat sc-stat-blue">
        <div class="sc-stat-top">
            <div class="sc-stat-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="8" r="3"/>
                    <circle cx="17" cy="9" r="2.5"/>
                    <path d="M3 20c.7-3.5 2.7-5 6-5s5.3 1.5 6 5"/>
                    <path d="M14 16c3-.1 5.2 1.2 6 4"/>
                </svg>
            </div>
            <div class="sc-stat-label">
                {{ __('ui.dashboard.total_patients') }}
            </div>
        </div>
        <div class="sc-stat-value">
            {{ number_format($totalPatients ?? 0) }}
        </div>
        <div class="sc-stat-growth">
            @if (isset($patientChange) && $patientChange !== null)
                @if ($patientChange > 0)
                    ↑ {{ $patientChange }}%
                @elseif ($patientChange < 0)
                    ↓ {{ abs($patientChange) }}%
                @else
                    0%
                @endif
            @else
                {{ __('ui.common.not_available') }}
            @endif
            <span class="sc-stat-period">
                {{ __('ui.dashboard.vs_last_month') }}
            </span>
        </div>
    </article>
    {{-- {{ __('ui.dashboard.appointments_today') }} --}}
    <article class="sc-stat sc-stat-green">
        <div class="sc-stat-top">
            <div class="sc-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="4" y="5" width="16" height="15" rx="2"/>
                    <path d="M8 3v4M16 3v4M4 10h16"/>
                    <path d="M8 14h2M14 14h2"/>
                </svg>
            </div>
            <div class="sc-stat-label">
                {{ __('ui.dashboard.appointments_today') }}
            </div>
        </div>
        <div class="sc-stat-value">
            {{ $todayAppointments ?? 0 }}
        </div>
        <div class="sc-stat-growth">
            @if (isset($appointmentChange) && $appointmentChange !== null)
                @if ($appointmentChange > 0)
                    ↑ {{ $appointmentChange }}%
                @elseif ($appointmentChange < 0)
                    ↓ {{ abs($appointmentChange) }}%
                @else
                    0%
                @endif
            @else
                {{ __('ui.common.not_available') }}
            @endif
            <span class="sc-stat-period">{{ __('ui.dashboard.vs_yesterday') }}</span>
        </div>
    </article>
    {{-- {{ __('ui.treatments.title') }} --}}
    <article class="sc-stat sc-stat-purple">
        <div class="sc-stat-top">
            <div class="sc-stat-icon">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M7 3c2.2 0 3 1.6 5 1.6S14.8 3 17 3c2.8 0 4 2.8 4 5.7
                    0 3.2-1.8 5.2-2.7 7.8-.7 2-1.7 3.5-3.5 3.5-1.9 0-2-2.2-2.8-2.2
                    -.8 0-.9 2.2-2.8 2.2-1.8 0-2.8-1.5-3.5-3.5C6.8 13.9 5 11.9 5 8.7
                    5 5.8 6.2 3 7 3Z"/>
                </svg>
            </div>
            <div class="sc-stat-label">
                {{ __('ui.treatments.title') }}
            </div>
        </div>
        <div class="sc-stat-value">
            {{ number_format($completedTreatments) }}
        </div>
        <div class="sc-stat-growth">
            @if ($completedTreatmentChange !== null)
                {{ $completedTreatmentChange > 0 ? '↑ ' : ($completedTreatmentChange < 0 ? '↓ ' : '') }}{{ abs($completedTreatmentChange) }}%
            @else
                {{ __('ui.common.not_available') }}
            @endif
            <span class="sc-stat-period">{{ __('ui.dashboard.vs_last_week') }}</span>
        </div>
    </article>
    {{-- {{ __('ui.reports.total_revenue') }} --}}
    <article class="sc-stat sc-stat-orange">
        <div class="sc-stat-top">
            <div class="sc-stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="8"/>
                    <path d="M12 8v8M9 11h5a2 2 0 0 1 0 4H9"/>
                </svg>
            </div>
            <div class="sc-stat-label">
                {{ __('ui.reports.total_revenue') }} ({{ __('ui.dashboard.financial_all_time') }})
            </div>
        </div>
        <div class="sc-stat-value">
            {{ $totalRevenue }}
        </div>
        <div class="sc-stat-growth">
            @if ($revenueChange !== null)
                {{ $revenueChange > 0 ? '↑ ' : ($revenueChange < 0 ? '↓ ' : '') }}{{ abs($revenueChange) }}%
            @else
                {{ __('ui.common.not_available') }}
            @endif
            <span class="sc-stat-period">{{ __('ui.dashboard.vs_last_week') }}</span>
        </div>
    </article>
</section>

                    {{-- =================================================
                         APPOINTMENTS + UPCOMING
                         ================================================= --}}
                    <div class="sc-middle-grid">


{{-- CHART --}}
<section class="sc-card sc-chart-card" id="scAppointmentsChart">

    <div class="sc-card-header">

        <div class="sc-card-title">
            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2">
                <rect x="3" y="4" width="18" height="17" rx="2"/>
                <path d="M8 2v4M16 2v4M3 9h18"/>
            </svg>

            <span>{{ __('ui.dashboard.overview_appointments') }}</span>
        </div>

        <div class="sc-periods">
            <button type="button"
                    class="sc-period active"
                    data-period="7">{{ __('ui.dashboard.seven_days') }}</button>

            <button type="button"
                    class="sc-period"
                    data-period="30">{{ __('ui.dashboard.thirty_days') }}</button>

            <button type="button"
                    class="sc-period"
                    data-period="90">{{ __('ui.dashboard.three_months') }}</button>

            <button type="button"
                    class="sc-period"
                    data-period="365">{{ __('ui.dashboard.one_year') }}</button>
        </div>

    </div>

    <div class="sc-chart-body">

        <div class="sc-chart-legend">

            <div class="sc-legend-item">
                <span class="sc-legend-dot sc-dot-blue"></span>
                {{ __('ui.dashboard.completed') }}
            </div>

            <div class="sc-legend-item">
                <span class="sc-legend-dot sc-dot-green"></span>
                {{ __('ui.dashboard.scheduled') }}
            </div>

        </div>

        {{-- JavaScript chart messages --}}
        <div id="scChartMessage"
             style="display:none; padding:8px 0; color:#8796a5; font-size:12px;">
        </div>

        <svg id="scAppointmentsSvg"
             class="sc-chart-svg"
             viewBox="0 0 650 145"
             preserveAspectRatio="none"
             role="img"
             aria-label="{{ __('ui.dashboard.overview_appointments') }}">

            <defs>
                <linearGradient id="scBlueGradient"
                                x1="0" y1="0"
                                x2="0" y2="1">
                    <stop offset="0%"
                          stop-color="#2787df"
                          stop-opacity=".20"/>
                    <stop offset="100%"
                          stop-color="#2787df"
                          stop-opacity=".015"/>
                </linearGradient>

                <linearGradient id="scGreenGradient"
                                x1="0" y1="0"
                                x2="0" y2="1">
                    <stop offset="0%"
                          stop-color="#20ae87"
                          stop-opacity=".25"/>
                    <stop offset="100%"
                          stop-color="#20ae87"
                          stop-opacity=".02"/>
                </linearGradient>
            </defs>

            {{-- Horizontal grid --}}
            <g class="sc-chart-grid"
               fill="none"
               stroke="#edf2f6"
               stroke-width="1">

                <line x1="35" y1="10" x2="635" y2="10"/>
                <line x1="35" y1="36" x2="635" y2="36"/>
                <line x1="35" y1="62" x2="635" y2="62"/>
                <line x1="35" y1="88" x2="635" y2="88"/>
                <line x1="35" y1="114" x2="635" y2="114"/>

                <line x1="35" y1="10" x2="35" y2="114"/>
                <line x1="135" y1="10" x2="135" y2="114"/>
                <line x1="235" y1="10" x2="235" y2="114"/>
                <line x1="335" y1="10" x2="335" y2="114"/>
                <line x1="435" y1="10" x2="435" y2="114"/>
                <line x1="535" y1="10" x2="535" y2="114"/>
                <line x1="635" y1="10" x2="635" y2="114"/>

            </g>

            {{-- Y-axis labels --}}
            <g class="sc-chart-y-labels"
               fill="#8796a5"
               font-size="7">

                <text x="14" y="12">25</text>
                <text x="14" y="38">20</text>
                <text x="14" y="64">15</text>
                <text x="14" y="90">10</text>
                <text x="18" y="116">0</text>

            </g>

            {{-- Scheduled area --}}
            <path class="sc-chart-green-area"
                  d="M35 76
                     C70 68 95 67 135 71
                     C170 75 200 69 235 72
                     C270 75 300 55 335 58
                     C370 61 400 77 435 68
                     C470 59 500 65 535 58
                     C570 51 600 63 635 40
                     L635 114 L35 114 Z"
                  fill="url(#scGreenGradient)"/>

            {{-- Completed area --}}
            <path class="sc-chart-blue-area"
                  d="M35 61
                     C70 48 98 49 135 54
                     C170 59 200 53 235 57
                     C270 61 300 37 335 41
                     C370 45 400 59 435 49
                     C470 39 500 47 535 42
                     C570 38 600 49 635 17
                     L635 114 L35 114 Z"
                  fill="url(#scBlueGradient)"/>

            {{-- Scheduled line --}}
            <path class="sc-chart-green-line"
                  d="M35 76
                     C70 68 95 67 135 71
                     C170 75 200 69 235 72
                     C270 75 300 55 335 58
                     C370 61 400 77 435 68
                     C470 59 500 65 535 58
                     C570 51 600 63 635 40"
                  fill="none"
                  stroke="#20ae87"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"/>

            {{-- Completed line --}}
            <path class="sc-chart-blue-line"
                  d="M35 61
                     C70 48 98 49 135 54
                     C170 59 200 53 235 57
                     C270 61 300 37 335 41
                     C370 45 400 59 435 49
                     C470 39 500 47 535 42
                     C570 38 600 49 635 17"
                  fill="none"
                  stroke="#2787df"
                  stroke-width="2.3"
                  stroke-linecap="round"
                  stroke-linejoin="round"/>

            {{-- Completed points --}}
            <g class="sc-chart-blue-points"
               fill="#2787df"
               stroke="#fff"
               stroke-width="1.3">
                <circle cx="35" cy="61" r="3"/>
                <circle cx="135" cy="54" r="3"/>
                <circle cx="235" cy="57" r="3"/>
                <circle cx="335" cy="41" r="3"/>
                <circle cx="435" cy="49" r="3"/>
                <circle cx="535" cy="42" r="3"/>
                <circle cx="635" cy="17" r="3"/>
            </g>

            {{-- Scheduled points --}}
            <g class="sc-chart-green-points"
               fill="#20ae87"
               stroke="#fff"
               stroke-width="1.2">
                <circle cx="35" cy="76" r="2.7"/>
                <circle cx="135" cy="71" r="2.7"/>
                <circle cx="235" cy="72" r="2.7"/>
                <circle cx="335" cy="58" r="2.7"/>
                <circle cx="435" cy="68" r="2.7"/>
                <circle cx="535" cy="58" r="2.7"/>
                <circle cx="635" cy="40" r="2.7"/>
            </g>

            {{-- X-axis dates --}}
            <g class="sc-chart-x-labels"
               fill="#8796a5"
               font-size="6.5">

                <text x="25" y="132">{{ today()->subDays(6)->locale(app()->getLocale())->translatedFormat('M d') }}</text>
                <text x="125" y="132">{{ today()->subDays(5)->locale(app()->getLocale())->translatedFormat('M d') }}</text>
                <text x="225" y="132">{{ today()->subDays(4)->locale(app()->getLocale())->translatedFormat('M d') }}</text>
                <text x="325" y="132">{{ today()->subDays(3)->locale(app()->getLocale())->translatedFormat('M d') }}</text>
                <text x="425" y="132">{{ today()->subDays(2)->locale(app()->getLocale())->translatedFormat('M d') }}</text>
                <text x="525" y="132">{{ today()->subDays(1)->locale(app()->getLocale())->translatedFormat('M d') }}</text>
                <text x="625" y="132" text-anchor="end">{{ today()->locale(app()->getLocale())->translatedFormat('M d') }}</text>

            </g>

        </svg>

    </div>
</section>


{{-- UPCOMING --}}
<section class="sc-card sc-upcoming-card">

    <div class="sc-card-header">

        <div class="sc-card-title">
            {{ __('ui.dashboard.upcoming_appointments') }}
        </div>

        <a href="{{ route('appointments.index') }}" class="sc-view-all">
            View All →
        </a>

    </div>

    <div class="sc-appointments">

        @forelse ($upcomingAppointments as $appointment)

            @php
                $patient = $appointment->patient;

                $patientName = $patient->name
                    ?? trim(
                        ($patient->first_name ?? '') . ' ' .
                        ($patient->last_name ?? '')
                    );

                if ($patientName === '') {
                    $patientName = __('ui.dashboard.patient_fallback', ['id' => $appointment->patient_id]);
                }

                $initials = collect(
                    preg_split('/\s+/', trim($patientName))
                )
                    ->filter()
                    ->take(2)
                    ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                    ->implode('');

                $status = strtolower($appointment->status ?? 'scheduled');
            @endphp

            <div class="sc-appointment">

                <div class="sc-time">
                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->locale(app()->getLocale())->isoFormat('h:mm A') }}
                </div>

                <div class="sc-person-avatar">
                    {{ $initials ?: 'P' }}
                </div>

                <div>
                    <div class="sc-person-name">
                        {{ $patientName }}
                    </div>

                    <div class="sc-person-type">
                        {{ $appointment->reason ?: __('ui.dashboard.dental_appointment') }}
                    </div>
                </div>

                <span class="sc-status {{ $status }}">
                    {{ __('ui.appointments.'.$status) }}
                </span>

            </div>

        @empty

            <div class="sc-appointment">
                <div class="sc-person-type">
                    {{ __('ui.dashboard.upcoming_empty') }}
                </div>
            </div>

        @endforelse

    </div>

</section>



</div>

                    {{-- =================================================
                         RECENT PATIENTS + QUICK ACTIONS
                         ================================================= --}}
                    <div class="sc-bottom-grid">

                        {{-- RECENT PATIENTS --}}
                        <section class="sc-card sc-patients-card">

                            <div class="sc-card-header">

                                <div class="sc-card-title">

                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                                        <path d="M8 2v4M16 2v4M3 9h18"/>
                                    </svg>

                                    {{ __('ui.dashboard.recent_patients') }}

                                </div>

<a href="{{ route('patients.index') }}" class="sc-view-all">
    View All →
</a>

                            </div>

                            <div class="sc-table-wrap">

                                <table class="sc-table">

                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>{{ __('ui.dashboard.name') }}</th>
                                            <th>{{ __('ui.dashboard.phone') }}</th>
                                            <th>{{ __('ui.dashboard.visit_date') }}</th>
                                            <th>{{ __('ui.common.status') }}</th>
                                        </tr>
                                    </thead>

<tbody>
    @forelse ($recentPatients as $patient)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                <div class="sc-patient">
                    <span class="sc-mini-avatar">
                        {{ strtoupper(
                            substr($patient->first_name ?? '', 0, 1) .
                            substr($patient->last_name ?? '', 0, 1)
                        ) }}
                    </span>
                    {{ trim(
                        ($patient->first_name ?? '') . ' ' .
                        ($patient->last_name ?? '')
                    ) ?: 'Unnamed Patient' }}
                </div>
            </td>
            <td>{{ $patient->phone ?: '—' }}</td>
            <td>
                {{ $patient->created_at
                    ? $patient->created_at->format('Y-m-d')
                    : '—' }}
            </td>
            <td>
                <span class="sc-active">
                    Registered
                </span>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" style="text-align: center; padding: 20px;">
                {{ __('ui.dashboard.no_patients') }}
            </td>
        </tr>
    @endforelse
</tbody>

                                </table>

                            </div>

                        </section>

                        {{-- QUICK ACTIONS --}}
                        <section class="sc-card sc-actions-card">

                            <div class="sc-card-header">

                                <div class="sc-card-title">
                                    {{ __('ui.common.quick_actions') }}
                                </div>

                            </div>

                            <div class="sc-actions">

                                <a href="{{ route('patients.create') }}" class="sc-action">

                                    <span class="sc-action-icon action-blue">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="9" cy="8" r="3"/>
                                            <path d="M3 20c.6-3.5 2.6-5 6-5"/>
                                            <path d="M17 12v6M14 15h6"/>
                                        </svg>
                                    </span>

                                    <span class="sc-action-text">
                                        {{ __('ui.patients.add') }}
                                    </span>

                                </a>

                                <a href="{{ route('appointments.create') }}" class="sc-action">

                                    <span class="sc-action-icon action-green">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="4" y="5" width="16" height="15" rx="2"/>
                                            <path d="M8 3v4M16 3v4M4 10h16"/>
                                        </svg>
                                    </span>

                                    <span class="sc-action-text">
                                        {{ __('ui.dashboard.new_appointment') }}
                                    </span>

                                </a>

                                <a href="{{ route('treatments.index') }}" class="sc-action">

                                    <span class="sc-action-icon action-purple">
                                        <svg viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M7 3c2.2 0 3 1.6 5 1.6S14.8 3 17 3c2.8 0 4 2.8 4 5.7
                                            0 3.2-1.8 5.2-2.7 7.8-.7 2-1.7 3.5-3.5 3.5-1.9 0-2-2.2-2.8-2.2
                                            -.8 0-.9 2.2-2.8 2.2-1.8 0-2.8-1.5-3.5-3.5C6.8 13.9 5 11.9 5 8.7
                                            5 5.8 6.2 3 7 3Z"/>
                                        </svg>
                                    </span>

                                    <span class="sc-action-text">
                                        Add Treatment
                                    </span>

                                </a>

                                <a href="http://127.0.0.1:8001/reports" class="sc-action">

                                    <span class="sc-action-icon action-cyan">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M4 19V5M4 19h17"/>
                                            <path d="m7 15 4-4 3 2 5-7"/>
                                        </svg>
                                    </span>

                                    <span class="sc-action-text">
                                        {{ __('ui.navigation.reports') }}
                                    </span>

                                </a>

                                <a href="{{ route('dental-chart.index') }}" class="sc-action">

                                    <span class="sc-action-icon action-pink">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M7 3c2.2 0 3 1.6 5 1.6S14.8 3 17 3c2.8 0 4 2.8 4 5.7
                                            0 3.2-1.8 5.2-2.7 7.8-.7 2-1.7 3.5-3.5 3.5-1.9 0-2-2.2-2.8-2.2
                                            -.8 0-.9 2.2-2.8 2.2-1.8 0-2.8-1.5-3.5-3.5C6.8 13.9 5 11.9 5 8.7
                                            5 5.8 6.2 3 7 3Z"/>
                                        </svg>
                                    </span>

                                    <span class="sc-action-text">
                                        {{ __('ui.navigation.dental_chart') }}
                                    </span>

                                </a>

                            </div>

                        </section>

                    </div>

                </section>

                {{-- =================================================
                     RIGHT COLUMN
                     ================================================= --}}
                <aside class="sc-right">

                    {{-- CALENDAR --}}
                    <section class="sc-card sc-calendar-card">

                        <div class="sc-calendar-header">

<button
    class="sc-calendar-arrow"
    id="scCalendarPrev"
    type="button"
    aria-label="{{ __('ui.dashboard.previous_month') }}"
>
    ‹
</button>

                            <div class="sc-calendar-month">
                                {{ __('ui.dashboard.calendar_loading') }}
                            </div>

<button
    class="sc-calendar-arrow"
    id="scCalendarNext"
    type="button"
    aria-label="{{ __('ui.dashboard.next_month') }}"
>
    ›
</button>

                        </div>

                        <div class="sc-calendar">

                            <div class="sc-calendar-days">
                                <span>{{ __('ui.dashboard.sun') }}</span>
                                <span>{{ __('ui.dashboard.mon') }}</span>
                                <span>{{ __('ui.dashboard.tue') }}</span>
                                <span>{{ __('ui.dashboard.wed') }}</span>
                                <span>{{ __('ui.dashboard.thu') }}</span>
                                <span>{{ __('ui.dashboard.fri') }}</span>
                                <span>{{ __('ui.dashboard.sat') }}</span>
                            </div>

                            <div class="sc-calendar-dates" id="scCalendarDates">



                            </div>

                        </div>

{{-- =================================================
     TODAY'S SCHEDULE
     ================================================= --}}
<div class="sc-schedule">
    <div class="sc-schedule-title">
        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 7v5l3 2"/>
        </svg>
        {{ __('ui.dashboard.today_schedule') }}
    </div>
    @forelse ($todaySchedule as $appointment)
        <div class="sc-schedule-row">
            {{-- Appointment Time --}}
            <span class="sc-schedule-time">
                {{ \Carbon\Carbon::parse($appointment->appointment_time)->locale(app()->getLocale())->isoFormat('h:mm A') }}
            </span>
            {{-- Patient Name --}}
            <span class="sc-schedule-name">
                {{ $appointment->patient
    ? trim($appointment->patient->first_name . ' ' . $appointment->patient->last_name)
    : __('ui.dashboard.unknown_patient') }}
            </span>
            {{-- Appointment Status --}}
            <span
                class="sc-schedule-status {{ strtolower($appointment->status) === 'completed' ? 'done' : '' }}"
                title="{{ __('ui.appointments.'.strtolower($appointment->status)) }}">
            </span>
        </div>
    @empty
        <div class="sc-schedule-row">
            <span class="sc-schedule-name">
                {{ __('remaining.dashboard.no_today_appointments') }}
            </span>
        </div>
    @endforelse
</div>

                    </section>

                  
{{-- PROMOTIONAL CARD --}}
<section class="sc-promo">

    <div class="sc-promo-content">

        <h2 class="sc-promo-title">
            {{ __('remaining.dashboard.healthy_teeth') }}<br>
            {{ __('remaining.dashboard.happy_life') }}
        </h2>

        <div class="sc-promo-text">
            {{ __('remaining.dashboard.checkups_help') }}<br>
            {{ __('ui.dashboard.prevent_bigger_problems') }}
        </div>

        <a href="{{ route('dashboard', ['appointment_history' => '1']) }}" class="sc-promo-button" data-open-appointment-history aria-haspopup="dialog" aria-controls="appointmentHistoryDialog">
            <span>{{ __('ui.dashboard.book_appointment') }}</span>

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2">
                <path d="M5 12h14M13 6l6 6-6 6"/>
            </svg>
        </a>

    </div>

    <div class="sc-promo-doctor">
        <img
            src="{{ asset('images/healthy-teeth-dentist.png') }}"
            alt="{{ __('ui.dashboard.female_dentist') }}"
            class="sc-promo-image"
        >
    </div>

</section>



                    </section>

                    {{-- REVENUE --}}
                    <section class="sc-card sc-revenue-card">

                        <div class="sc-card-header">

                            <div class="sc-card-title">
                    {{ __('ui.dashboard.revenue_summary') }}
                            </div>

                            <span class="sc-view-all">
                                {{ __('ui.dashboard.this_week') }}
                            </span>

                        </div>

                        <div class="sc-revenue-content">

                            <div class="sc-revenue-value">
                                @money($thisWeekRevenue, 0)
                            </div>

                            <div class="sc-revenue-change">
                                @if ($revenueChange !== null)
                                {{ $revenueChange > 0 ? '↑ ' : ($revenueChange < 0 ? '↓ ' : '') }}{{ abs($revenueChange) }}% {{ __('ui.dashboard.from_last_week') }}
                                @else
                                    {{ __('ui.common.not_available') }} {{ __('ui.dashboard.from_last_week') }}
                                @endif
                            </div>

                            <div class="sc-revenue-bars">

                                @foreach ($weeklyRevenueHeights as $dayIndex => $height)
                                    <div class="sc-bar {{ $dayIndex === $todayWeekday ? 'active' : '' }}" style="height:{{ $height }}%"></div>
                                @endforeach

                            </div>

                            <div class="sc-revenue-labels">
                                <span>{{ __('ui.dashboard.mon') }}</span>
                                <span>{{ __('ui.dashboard.tue') }}</span>
                                <span>{{ __('ui.dashboard.wed') }}</span>
                                <span>{{ __('ui.dashboard.thu') }}</span>
                                <span>{{ __('ui.dashboard.fri') }}</span>
                                <span>{{ __('ui.dashboard.sat') }}</span>
                                <span>{{ __('ui.dashboard.sun') }}</span>
                            </div>

                        </div>

                    </section>

                </aside>

            </div>

        </div>

    </main>

</div>

<script>
    /* =========================================================
       MOBILE SIDEBAR
       ========================================================= */

    (function () {

        const toggle = document.getElementById('scMobileToggle');
        const sidebar = document.getElementById('scSidebar');
        const overlay = document.getElementById('scOverlay');

        if (!toggle || !sidebar || !overlay) {
            return;
        }

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            document.body.style.overflow = '';
        }

        toggle.addEventListener('click', function () {
            if (sidebar.classList.contains('open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });

        overlay.addEventListener('click', closeSidebar);

        window.addEventListener('resize', function () {
            if (window.innerWidth > 850) {
                closeSidebar();
            }
        });

    })();


/* =========================================================
   APPOINTMENTS OVERVIEW
   Dynamic Laravel database chart
   Preserves the existing SVG design and CSS classes.
   ========================================================= */
(function () {
    const card = document.getElementById('scAppointmentsChart');

    if (!card) return;

    const svg = document.getElementById('scAppointmentsSvg');
    const message = document.getElementById('scChartMessage');
    const buttons = card.querySelectorAll('.sc-period');

    if (!svg || !buttons.length) return;

    const endpoint = @json(route('dashboard.appointments-chart'));
    const isRtl = document.documentElement.dir === 'rtl';
    const pointTemplate = @json(__('ui.dashboard.chart_point_details'), JSON_UNESCAPED_UNICODE);
    const seriesLabels = {
        completed: @json(__('ui.dashboard.completed'), JSON_UNESCAPED_UNICODE),
        scheduled: @json(__('ui.dashboard.scheduled'), JSON_UNESCAPED_UNICODE),
    };
    const NS = 'http://www.w3.org/2000/svg';

    const completedLine = svg.querySelector('.sc-chart-blue-line');
    const scheduledLine = svg.querySelector('.sc-chart-green-line');
    const completedArea = svg.querySelector('.sc-chart-blue-area');
    const scheduledArea = svg.querySelector('.sc-chart-green-area');

    const completedPoints = svg.querySelector('.sc-chart-blue-points');
    const scheduledPoints = svg.querySelector('.sc-chart-green-points');

    const yLabels = svg.querySelector('.sc-chart-y-labels');
    const xLabels = svg.querySelector('.sc-chart-x-labels');

    const grid = svg.querySelector('.sc-chart-grid');

    if (
        !completedLine || !scheduledLine ||
        !completedArea || !scheduledArea ||
        !completedPoints || !scheduledPoints ||
        !yLabels || !xLabels || !grid
    ) {
        console.error('Appointments chart SVG elements are missing.');
        return;
    }

    const LEFT = 35;
    const RIGHT = 635;
    const TOP = 10;
    const BOTTOM = 114;
    const WIDTH = RIGHT - LEFT;
    const HEIGHT = BOTTOM - TOP;

    let activeRequest = null;

    function showMessage(text) {
        if (!message) return;

        message.textContent = text;
        message.style.display = 'block';
    }

    function hideMessage() {
        if (!message) return;

        message.textContent = '';
        message.style.display = 'none';
    }

    function createSvgElement(tag, attributes = {}) {
        const element = document.createElementNS(NS, tag);

        Object.entries(attributes).forEach(([key, value]) => {
            element.setAttribute(key, String(value));
        });

        return element;
    }

    // Smooth curved line, matching the original chart style.
    function makeSmoothPath(points) {
        if (!points.length) return '';

        if (points.length === 1) {
            return `M ${points[0].x} ${points[0].y}`;
        }

        let path = `M ${points[0].x} ${points[0].y}`;

        for (let i = 0; i < points.length - 1; i++) {
            const current = points[i];
            const next = points[i + 1];
            const middleX = (current.x + next.x) / 2;

            path += ` C ${middleX} ${current.y}, ${middleX} ${next.y}, ${next.x} ${next.y}`;
        }

        return path;
    }

    function makeAreaPath(points) {
        if (!points.length) return '';

        return (
            makeSmoothPath(points) +
            ` L ${points[points.length - 1].x} ${BOTTOM}` +
            ` L ${points[0].x} ${BOTTOM} Z`
        );
    }

    function updateGrid(maxValue) {
        const horizontalLines = Array.from(
            grid.querySelectorAll('line')
        ).filter(line =>
            line.getAttribute('y1') === line.getAttribute('y2')
        );

        horizontalLines.forEach((line, index) => {
            const y = TOP + (HEIGHT * index / 4);

            line.setAttribute('x1', LEFT);
            line.setAttribute('x2', RIGHT);
            line.setAttribute('y1', y);
            line.setAttribute('y2', y);
        });

        const labels = Array.from(yLabels.querySelectorAll('text'));

        labels.forEach((label, index) => {
            const y = TOP + (HEIGHT * index / 4);
            const value = Math.round(maxValue * (4 - index) / 4);

            label.setAttribute('x', isRtl ? RIGHT + 7 : LEFT - 7);
            label.setAttribute('y', y + 3);
            label.setAttribute('text-anchor', isRtl ? 'start' : 'end');
            label.textContent = value;
        });
    }

    function updatePoints(group, points, color, radius, series, dates, values) {
        group.replaceChildren();

        points.forEach((point, index) => {
            const circle = createSvgElement('circle', {
                cx: point.x,
                cy: point.y,
                r: radius,
                fill: color,
                stroke: '#fff',
                'stroke-width': 1.3
            });
            const tooltip = createSvgElement('title');
            tooltip.textContent = pointTemplate
                .replace(':series', seriesLabels[series])
                .replace(':date', dates[index] || '')
                .replace(':count', String(values[index]));
            circle.appendChild(tooltip);
            group.appendChild(circle);
        });
    }

    function updateDateLabels(labels) {
        xLabels.replaceChildren();

        if (!labels.length) return;

        // Keep approximately seven date labels, as in the original design.
        const desiredCount = Math.min(7, labels.length);
        const indexes = [];

        if (desiredCount === 1) {
            indexes.push(0);
        } else {
            for (let i = 0; i < desiredCount; i++) {
                indexes.push(
                    Math.round(i * (labels.length - 1) / (desiredCount - 1))
                );
            }
        }

        [...new Set(indexes)].forEach(index => {
            const x = labels.length === 1
                ? (LEFT + RIGHT) / 2
                : isRtl
                    ? RIGHT - (index / (labels.length - 1)) * WIDTH
                    : LEFT + (index / (labels.length - 1)) * WIDTH;

            const text = createSvgElement('text', {
                x,
                y: 132,
                fill: '#8796a5',
                'font-size': 6.5,
                'text-anchor': isRtl
                    ? (index === labels.length - 1 ? 'start' : index === 0 ? 'end' : 'middle')
                    : (index === labels.length - 1 ? 'end' : index === 0 ? 'start' : 'middle'),
                direction: isRtl ? 'rtl' : 'ltr',
                'unicode-bidi': 'plaintext'
            });

            text.textContent = labels[index] || '';
            xLabels.appendChild(text);
        });
    }

    function drawChart(data) {
        if (
            !Array.isArray(data.labels) ||
            !Array.isArray(data.completed) ||
            !Array.isArray(data.scheduled)
        ) {
            throw new Error('The chart response has an invalid format.');
        }

        const count = Math.min(
            data.labels.length,
            data.completed.length,
            data.scheduled.length
        );

        if (count === 0) {
        showMessage(@json(__('ui.dashboard.chart_no_data'), JSON_UNESCAPED_UNICODE));
            return;
        }

        const labels = data.labels.slice(0, count);

        const completed = data.completed.slice(0, count).map(value =>
            Math.max(0, Number(value) || 0)
        );

        const scheduled = data.scheduled.slice(0, count).map(value =>
            Math.max(0, Number(value) || 0)
        );

        const highest = Math.max(0, ...completed, ...scheduled);

        // Use a rounded scale while retaining the original chart proportions.
        const maxValue = Math.max(5, Math.ceil(highest / 5) * 5);

        const toPoints = values => values.map((value, index) => ({
            x: count === 1
                ? (LEFT + RIGHT) / 2
                : isRtl
                    ? RIGHT - (index / (count - 1)) * WIDTH
                    : LEFT + (index / (count - 1)) * WIDTH,
            y: BOTTOM - (value / maxValue) * HEIGHT
        }));

        const bluePoints = toPoints(completed);
        const greenPoints = toPoints(scheduled);

        completedLine.setAttribute('d', makeSmoothPath(bluePoints));
        scheduledLine.setAttribute('d', makeSmoothPath(greenPoints));

        completedArea.setAttribute('d', makeAreaPath(bluePoints));
        scheduledArea.setAttribute('d', makeAreaPath(greenPoints));

        updatePoints(completedPoints, bluePoints, '#2787df', count > 30 ? 1.8 : 3, 'completed', labels, completed);
        updatePoints(scheduledPoints, greenPoints, '#20ae87', count > 30 ? 1.8 : 2.7, 'scheduled', labels, scheduled);

        updateGrid(maxValue);
        updateDateLabels(labels);

        if (highest === 0) {
            showMessage(@json(__('ui.dashboard.chart_no_data'), JSON_UNESCAPED_UNICODE));
        } else {
            hideMessage();
        }
    }

    async function loadChart(period) {
        if (activeRequest) {
            activeRequest.abort();
        }

        const controller = new AbortController();
        activeRequest = controller;

        buttons.forEach(button => {
            const isActive = button.dataset.period === String(period);

            button.classList.toggle('active', isActive);
            button.setAttribute('aria-pressed', String(isActive));
        });

        showMessage(@json(__('ui.dashboard.chart_loading'), JSON_UNESCAPED_UNICODE));

        try {
            const url = new URL(endpoint, window.location.origin);
            url.searchParams.set('period', period);

            const response = await fetch(url.toString(), {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error(`Request failed: ${response.status}`);
            }

            const data = await response.json();

            // Ignore an older request if a newer period was selected.
            if (activeRequest !== controller) return;

            drawChart(data);
        } catch (error) {
            if (error.name === 'AbortError') return;

            console.error('Appointments chart error:', error);
            showMessage(@json(__('ui.dashboard.chart_load_error'), JSON_UNESCAPED_UNICODE));
        } finally {
            if (activeRequest === controller) {
                activeRequest = null;
            }
        }
    }

    buttons.forEach(button => {
        button.addEventListener('click', function () {
            loadChart(this.dataset.period || '7');
        });
    });

    // Automatically load real appointment data on page opening.
    loadChart('7');
})();


    /* =========================================================
       SIDEBAR ACTIVE STATE
       ========================================================= */

    (function () {

        const items = document.querySelectorAll('.sc-nav-item');

        items.forEach(function (item) {

            item.addEventListener('click', function () {

                items.forEach(function (navItem) {
                    navItem.classList.remove('active');
                });

                item.classList.add('active');

            });

        });

    })();


    /* =========================================================
       DARK MODE
       ========================================================= */

    (function () {

        const darkModeButton = document.querySelector('[data-theme-toggle]');

        if (!darkModeButton) {
            return;
        }

        const storageKey = 'smilecare_dark_mode';

        /* Load saved theme */
        const savedTheme = localStorage.getItem(storageKey);

        if (savedTheme === 'enabled') {
            document.body.classList.add('dark-mode');

            darkModeButton.setAttribute(
                'aria-label',
                @json(__('ui.navigation.light_mode'))
            );
        }

        /* Toggle theme */
        darkModeButton.addEventListener('click', function () {

            document.body.classList.toggle('dark-mode');

            const isDarkMode =
                document.body.classList.contains('dark-mode');

            localStorage.setItem(
                storageKey,
                isDarkMode ? 'enabled' : 'disabled'
            );

            /* Accessibility */
            darkModeButton.setAttribute(
                'aria-label',
                isDarkMode ? @json(__('ui.navigation.light_mode')) : @json(__('ui.navigation.dark_mode'))
            );

        });

    })();


    /* =========================================================
       FULL FUNCTIONAL CALENDAR
       ========================================================= */

    (function () {

        /*
         * Find the existing calendar elements.
         * No HTML restructuring is required.
         */

        const calendarMonth = document.querySelector(
            '.sc-calendar-month'
        );

        const calendarDates = document.querySelector(
            '.sc-calendar-dates'
        );

        const calendarArrows = document.querySelectorAll(
            '.sc-calendar-arrow'
        );

        if (!calendarMonth || !calendarDates) {
            return;
        }


        /* ---------------------------------------------------------
           MONTH NAMES
           --------------------------------------------------------- */

        const monthNames = @json(__('ui.dashboard.months'), JSON_UNESCAPED_UNICODE);


        /* ---------------------------------------------------------
           CURRENT DATE
           --------------------------------------------------------- */

        const today = new Date();

        let currentMonth = today.getMonth();
        let currentYear = today.getFullYear();
        /* ---------------------------------------------------------
   UPDATE WELCOME TODAY DATE
   --------------------------------------------------------- */

const todayDateElement = document.getElementById('scTodayDate');

if (todayDateElement) {

    const todayDay = today.getDate();

    const todayMonth = monthNames[today.getMonth()];

    const todayYear = today.getFullYear();

    todayDateElement.textContent =
        @json(__('ui.dashboard.today_prefix'), JSON_UNESCAPED_UNICODE) + ' ' +
        todayDay +
        ' ' +
        todayMonth +
        ' ' +
        todayYear;

}


        /* ---------------------------------------------------------
           SELECTED DATE
           --------------------------------------------------------- */

        let selectedDate = null;


        /* ---------------------------------------------------------
           CREATE CALENDAR
           --------------------------------------------------------- */

        function renderCalendar() {

            /*
             * First day of current month
             * 0 = Sunday
             * 1 = Monday
             * ...
             * 6 = Saturday
             */

            const firstDay = new Date(
                currentYear,
                currentMonth,
                1
            ).getDay();


            /*
             * Number of days in current month
             */

            const daysInMonth = new Date(
                currentYear,
                currentMonth + 1,
                0
            ).getDate();


            /*
             * Number of days in previous month
             */

            const daysInPreviousMonth = new Date(
                currentYear,
                currentMonth,
                0
            ).getDate();


            /*
             * Update month title
             */

            calendarMonth.textContent =
                monthNames[currentMonth] + ' ' + currentYear;


            /*
             * Clear old dates
             */

            calendarDates.innerHTML = '';


            /* -----------------------------------------------------
               PREVIOUS MONTH DAYS
               ----------------------------------------------------- */

            for (let i = firstDay - 1; i >= 0; i--) {

                const span = document.createElement('span');

                span.classList.add('muted');

                span.textContent =
                    daysInPreviousMonth - i;

                calendarDates.appendChild(span);
            }


            /* -----------------------------------------------------
               CURRENT MONTH DAYS
               ----------------------------------------------------- */

            for (let day = 1; day <= daysInMonth; day++) {

                const span = document.createElement('span');

                span.textContent = day;

                /*
                 * Store complete date
                 */

                span.dataset.date =
                    formatDate(
                        currentYear,
                        currentMonth,
                        day
                    );


                /*
                 * Check if this is today's date
                 */

                const isToday =
                    day === today.getDate() &&
                    currentMonth === today.getMonth() &&
                    currentYear === today.getFullYear();


                if (isToday) {
                    span.classList.add('today');
                }


                /*
                 * Selected date
                 */

                if (
                    selectedDate &&
                    selectedDate.year === currentYear &&
                    selectedDate.month === currentMonth &&
                    selectedDate.day === day
                ) {
                    span.classList.add('selected-date');
                }


                /*
                 * Make date clickable
                 */

                span.setAttribute(
                    'role',
                    'button'
                );

                span.setAttribute(
                    'tabindex',
                    '0'
                );


                /*
                 * Mouse click
                 */

                span.addEventListener(
                    'click',
                    function () {

                        selectDate(
                            currentYear,
                            currentMonth,
                            day
                        );

                    }
                );


                /*
                 * Keyboard support
                 */

                span.addEventListener(
                    'keydown',
                    function (event) {

                        if (
                            event.key === 'Enter' ||
                            event.key === ' '
                        ) {

                            event.preventDefault();

                            selectDate(
                                currentYear,
                                currentMonth,
                                day
                            );

                        }

                    }
                );


                calendarDates.appendChild(span);
            }


            /* -----------------------------------------------------
               NEXT MONTH PREVIEW DAYS
               ----------------------------------------------------- */

            /*
             * Total cells should normally be 35 or 42.
             */

            const totalCells =
                calendarDates.children.length;

            const remainingCells =
                totalCells <= 35
                    ? 35 - totalCells
                    : 42 - totalCells;


            for (
                let day = 1;
                day <= remainingCells;
                day++
            ) {

                const span = document.createElement('span');

                span.classList.add('muted');

                span.textContent = day;

                calendarDates.appendChild(span);
            }

        }


        /* ---------------------------------------------------------
           FORMAT DATE
           --------------------------------------------------------- */

        function formatDate(year, month, day) {

            const formattedMonth =
                String(month + 1).padStart(2, '0');

            const formattedDay =
                String(day).padStart(2, '0');

            return (
                year +
                '-' +
                formattedMonth +
                '-' +
                formattedDay
            );

        }


        /* ---------------------------------------------------------
           SELECT DATE
           --------------------------------------------------------- */

        function selectDate(year, month, day) {

            selectedDate = {
                year: year,
                month: month,
                day: day
            };


            /*
             * Re-render calendar
             * so selected date receives correct styling.
             */

            renderCalendar();


            /*
             * Create selected date string
             */

            const selectedDateString =
                formatDate(
                    year,
                    month,
                    day
                );


            /*
             * Make selected date available globally.
             * Other dashboard modules can use this later.
             */

            window.smileCareSelectedDate =
                selectedDateString;


            /*
             * Dispatch custom event.
             * Useful later for Today's Schedule,
             * appointments, etc.
             */

            window.dispatchEvent(
                new CustomEvent(
                    'smilecare:dateSelected',
                    {
                        detail: {
                            date: selectedDateString,
                            year: year,
                            month: month,
                            day: day
                        }
                    }
                )
            );

        }


        /* ---------------------------------------------------------
           PREVIOUS MONTH
           --------------------------------------------------------- */

        function previousMonth() {

            currentMonth--;

            if (currentMonth < 0) {

                currentMonth = 11;

                currentYear--;

            }

            /*
             * Remove old selection when changing month.
             */

            selectedDate = null;

            renderCalendar();

        }


        /* ---------------------------------------------------------
           NEXT MONTH
           --------------------------------------------------------- */

        function nextMonth() {

            currentMonth++;

            if (currentMonth > 11) {

                currentMonth = 0;

                currentYear++;

            }

            /*
             * Remove old selection when changing month.
             */

            selectedDate = null;

            renderCalendar();

        }


        /* ---------------------------------------------------------
           ARROW BUTTONS
           --------------------------------------------------------- */

        if (calendarArrows.length >= 2) {

            /*
             * First arrow = Previous
             */

            calendarArrows[0].addEventListener(
                'click',
                previousMonth
            );


            /*
             * Second arrow = Next
             */

            calendarArrows[calendarArrows.length - 1]
                .addEventListener(
                    'click',
                    nextMonth
                );

        }


        /* ---------------------------------------------------------
           INITIAL RENDER
           --------------------------------------------------------- */

        renderCalendar();


        /* ---------------------------------------------------------
           MAKE CALENDAR AVAILABLE GLOBALLY
           --------------------------------------------------------- */

        window.smileCareCalendar = {

            previousMonth: previousMonth,

            nextMonth: nextMonth,

            render: renderCalendar,

            getCurrentMonth: function () {
                return currentMonth;
            },

            getCurrentYear: function () {
                return currentYear;
            },

            getSelectedDate: function () {
                return window.smileCareSelectedDate || null;
            }

        };

    })();

</script>

<dialog id="appointmentHistoryDialog" class="sc-history-dialog" aria-labelledby="appointmentHistoryTitle">
    <section class="sc-card sc-history-card">
        <div class="sc-card-header sc-history-dialog-head">
            <div class="sc-card-title" id="appointmentHistoryTitle">{{ __('ui.dashboard.appointment_history') }}</div>
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('appointments.create') }}" class="sc-history-new">{{ __('ui.dashboard.new_appointment') }}</a>
                <button type="button" class="sc-history-close" data-close-appointment-history aria-label="{{ __('ui.dashboard.close_appointment_history') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </div>
        </div>

        <nav class="sc-history-tabs" aria-label="{{ __('ui.dashboard.appointment_history_filters') }}">
            @foreach (['all' => __('ui.dashboard.all_filter'), 'today' => __('ui.dashboard.today_filter'), 'upcoming' => __('ui.dashboard.upcoming_filter'), 'past' => __('ui.dashboard.past_filter')] as $filter => $label)
                <a href="{{ route('dashboard', ['appointment_view' => $filter, 'appointment_history' => '1']) }}"
                   class="{{ $historyFilter === $filter ? 'active' : '' }}"
                   @if ($historyFilter === $filter) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>

        <div class="sc-history-list">
            @forelse ($appointmentHistory as $appointment)
                @php
                    $historyPatient = $appointment->patient;
                    $historyPatientName = trim(($historyPatient->first_name ?? '').' '.($historyPatient->last_name ?? ''));
                    $historyStart = \Carbon\CarbonImmutable::parse(
                        $appointment->appointment_date->format('Y-m-d').' '.$appointment->appointment_time,
                        $timezone
                    );
                    $historyEnd = $historyStart->addMinutes(\App\Models\Appointment::DEFAULT_DURATION_MINUTES);
                    $historyStatus = strtolower($appointment->status ?? 'scheduled');
                @endphp
                <article class="sc-history-row">
                    <div class="sc-history-main">
                        <strong>{{ $historyPatientName !== '' ? $historyPatientName : __('ui.dashboard.patient_fallback', ['id' => $appointment->patient_id]) }}</strong>
                        <span>{{ $appointment->reason ?: __('ui.dashboard.dental_appointment') }}</span>
                        @if ($appointment->doctor_name)
                            <span>{{ $appointment->doctor_name }}</span>
                        @endif
                    </div>
                    <div class="sc-history-datetime">
                        <strong>{{ $historyStart->locale(app()->getLocale())->translatedFormat('M j, Y') }}</strong>
                        <span>{{ $historyStart->locale(app()->getLocale())->isoFormat('h:mm A') }} - {{ $historyEnd->locale(app()->getLocale())->isoFormat('h:mm A') }}</span>
                    </div>
                    <span class="sc-status {{ $historyStatus }}">{{ __('ui.appointments.'.$historyStatus) }}</span>
                </article>
            @empty
                <p class="sc-history-empty">
                    {{ match ($historyFilter) {
                        'today' => __('remaining.dashboard.no_today_appointments'),
                        'upcoming' => __('ui.dashboard.upcoming_empty'),
                        'past' => __('ui.dashboard.no_appointments'),
                        default => __('ui.dashboard.no_appointments'),
                    } }}
                </p>
            @endforelse
        </div>

        @if ($appointmentHistory->hasPages())
            <div class="sc-history-pagination">
                <span>{{ __('ui.dashboard.showing_history', ['first' => $appointmentHistory->firstItem(), 'last' => $appointmentHistory->lastItem(), 'total' => $appointmentHistory->total()]) }}</span>
                <div>
                    @if ($appointmentHistory->previousPageUrl())
                        <a href="{{ $appointmentHistory->previousPageUrl() }}" aria-label="{{ __('ui.dashboard.previous_page') }}">{{ __('ui.dashboard.previous_page') }}</a>
                    @endif
                    @if ($appointmentHistory->nextPageUrl())
                        <a href="{{ $appointmentHistory->nextPageUrl() }}" aria-label="{{ __('ui.dashboard.next_page') }}">{{ __('ui.dashboard.next_page') }}</a>
                    @endif
                </div>
            </div>
        @endif
    </section>
</dialog>

<script>
    (() => {
        const dialog = document.getElementById('appointmentHistoryDialog');
        const trigger = document.querySelector('[data-open-appointment-history]');
        const closeButton = dialog?.querySelector('[data-close-appointment-history]');
        if (!dialog || !trigger || !closeButton) return;

        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            if (!dialog.open) dialog.showModal();
        });
        closeButton.addEventListener('click', () => dialog.close());
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
        dialog.addEventListener('close', () => {
            const url = new URL(window.location.href);
            if (url.searchParams.has('appointment_history')) {
                url.searchParams.delete('appointment_history');
                window.history.replaceState({}, '', url);
            }
        });

        if (@json($historyOpen)) dialog.showModal();
    })();
</script>
</body>
</html>
