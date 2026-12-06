    <style>
        /* =========================================================
           SMILECARE DENTAL DASHBOARD
           ========================================================= */

        :root {
            --navy: #08243f;
            --navy-2: #0d3151;
            --blue: #2385df;
            --blue-light: #eaf5ff;
            --green: #20b486;
            --green-light: #e9faf5;
            --purple: #7355dc;
            --purple-light: #f2efff;
            --orange: #ed8b25;
            --orange-light: #fff5e8;
            --pink: #ec4d86;

            --text: #112b46;
            --text-2: #52657a;
            --muted: #8190a0;

            --bg: #f5f9fc;
            --white: #ffffff;
            --border: #e6edf3;

            --shadow: 0 4px 18px rgba(23, 55, 82, .055);
            --shadow-hover: 0 10px 28px rgba(23, 55, 82, .10);

            --sidebar-width: 185px;
            --right-width: 210px;
            --radius: 11px;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
        }

        body {
            font-family:
                Inter,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                Roboto,
                Arial,
                sans-serif;

            background: var(--bg);
            color: var(--text);
            font-size: 13px;
        }

        button,
        input {
            font-family: inherit;
        }

        button {
            cursor: pointer;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* =========================================================
           APP LAYOUT
           ========================================================= */

        .sc-app {
            min-height: 100vh;
            display: flex;
            background: var(--bg);
        }

        /* =========================================================
           SIDEBAR
           ========================================================= */

        .sc-sidebar {
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            min-height: 100vh;

            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 100;

            background:
                linear-gradient(
                    180deg,
                    #071f37 0%,
                    #092b49 48%,
                    #071f37 100%
                );

            color: #fff;
            display: flex;
            flex-direction: column;

            overflow: hidden;
        }

        .sc-brand {
            height: 62px;
            min-height: 62px;
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 0 10px;
            overflow: hidden;
        }

        .sc-brand-logo {
            width: var(--clinic-brand-logo-size, 34px);
            height: var(--clinic-brand-logo-size, 34px);
            flex: 0 0 var(--clinic-brand-logo-size, 34px);
            object-fit: contain;
        }

        .sc-brand-name {
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
            font-size: 9px;
            line-height: 1.05;
            font-weight: 700;
            letter-spacing: -.12px;
            overflow-wrap: anywhere;
        }

        .sc-brand-copy {
            flex: 1 1 auto;
            min-width: 0;
            display: grid;
            align-content: center;
            gap: 1px;
        }

        .sc-brand-logo[hidden] {
            display: none !important;
        }

        .sc-brand-sub {
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
            margin-top: 0;
            color: #9fb4c7;
            font-size: 7px;
            line-height: 1.15;
            letter-spacing: 0;
        }

        .sc-nav {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            padding: 1px 11px 0;
            scrollbar-width: thin;
        }

        .sc-nav-section {
            margin: 0 0 7px;
        }

        .sc-nav-heading {
            padding: 8px 11px 5px;
            color: #8fa7bd;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: .08em;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .sc-nav-group-toggle {
            width: 100%;
            min-height: 29px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 0 11px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: #8fa7bd;
            font: inherit;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: .08em;
            text-align: start;
            text-transform: uppercase;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }

        .sc-nav-group-toggle:hover,
        .sc-nav-group-toggle:focus-visible {
            background: rgba(255,255,255,.075);
            color: #fff;
            outline: none;
        }

        .sc-nav-group-toggle > span {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sc-nav-chevron {
            width: 13px;
            height: 13px;
            flex: 0 0 13px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .2s ease;
        }

        .sc-nav-group-toggle[aria-expanded="true"] .sc-nav-chevron {
            transform: rotate(180deg);
        }

        .sc-nav-group-panel {
            height: auto;
            overflow: hidden;
            padding-inline-start: 6px;
            transition: height .22s ease;
        }

        .sc-nav-group-panel[hidden] {
            display: none !important;
        }

        .sc-nav-item {
            height: 32px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 11px;
            margin-bottom: 5px;
            border-radius: 6px;
            color: #c2d0dc;
            font-size: 10.5px;
            transition: .2s ease;
        }

        .sc-nav-item:hover {
            background: rgba(255,255,255,.075);
            color: #fff;
        }

        .sc-nav-item.active {
            color: #fff;
            background: linear-gradient(
                90deg,
                #1675d0,
                #176bc0
            );
            box-shadow:
                inset 0 1px 0 rgba(255,255,255,.08),
                0 4px 12px rgba(0,0,0,.12);
        }

        .sc-nav-icon {
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sc-nav-icon svg {
            width: 15px;
            height: 15px;
        }

        .sc-sidebar-bottom {
            margin-top: auto;
            padding: 0 15px 18px;
            text-align: center;
        }

        .sc-tooth-large {
            width: 63px;
            height: 63px;
            margin: 0 auto 7px;
            color: #36a6ed;
            filter: drop-shadow(0 0 12px rgba(39,156,230,.35));
        }

        .sc-sidebar-slogan {
            color: #83c8f3;
            font-size: 10px;
            line-height: 1.35;
        }

        /* =========================================================
           MAIN AREA
           ========================================================= */

        .sc-main {
            width: calc(100% - var(--sidebar-width));
            margin-left: var(--sidebar-width);
            min-width: 0;
        }

        /* =========================================================
           TOPBAR
           ========================================================= */

        .sc-topbar {
            height: 52px;
            background: #fff;
            border-bottom: 1px solid var(--border);

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 19px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .sc-mobile-toggle {
            display: none;
            width: 34px;
            height: 34px;
            border: 0;
            background: #edf5fb;
            color: var(--navy);
            border-radius: 7px;
            align-items: center;
            justify-content: center;
        }

        .sc-search {
            width: 275px;
            height: 28px;
            background: #f3f7fb;
            border-radius: 7px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 10px;
            color: #8192a4;
        }

        .sc-search svg {
            width: 14px;
            height: 14px;
        }

        .sc-search input {
            border: 0;
            outline: 0;
            background: transparent;
            width: 100%;
            color: var(--text);
            font-size: 9px;
        }

        .sc-search input::placeholder {
            color: #8a9aac;
        }

        .sc-top-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

.sc-top-icon {
    width: 24px;
    height: 24px;

    color: #18344e;
    position: relative;

    display: flex;
    align-items: center;
    justify-content: center;

    border: none !important;
    outline: none !important;
    background: transparent !important;
    box-shadow: none !important;

    padding: 0;
    margin: 0;

    cursor: pointer;
}

.sc-top-icon:hover {
    background: transparent !important;
    color: #1677d2;
}

.sc-top-icon svg {
    width: 18px;
    height: 18px;
}

.sc-notification-badge {
    position: absolute;

    top: -6px;
    right: -6px;

    min-width: 14px;
    height: 14px;

    padding: 0 3px;

    border-radius: 50%;

    background: #ef3458;
    color: #fff;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 8px;
    font-weight: 700;
    line-height: 1;

    border: 2px solid #fff;
}

.sc-reminder-menu {
    position: relative;
}

.sc-reminder-panel {
    position: absolute;
    z-index: 30;
    top: calc(100% + 12px);
    right: -8px;
    width: min(360px, calc(100vw - 24px));
    max-height: min(440px, calc(100vh - 90px));
    overflow-y: auto;
    border: 1px solid #dce6ef;
    border-radius: 10px;
    background: #fff;
    color: #193554;
    box-shadow: 0 12px 32px #112b4626;
}

.sc-reminder-panel[hidden] {
    display: none;
}

.sc-reminder-panel-head {
    position: sticky;
    top: 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 12px 14px;
    border-bottom: 1px solid #e8eef4;
    background: #fff;
    font-size: 12px;
}

.sc-reminder-panel-head span,
.sc-reminder-read-label {
    color: #71839b;
    font-size: 10px;
}

.sc-reminder-item {
    padding: 12px 14px;
    border-bottom: 1px solid #edf1f5;
    font-size: 10px;
}

.sc-reminder-item.is-unread {
    background: #f4f9ff;
}

.sc-reminder-item strong {
    display: block;
    margin-bottom: 5px;
    font-size: 11px;
}

.sc-reminder-item p {
    margin: 3px 0;
    color: #647991;
    line-height: 1.45;
    overflow-wrap: anywhere;
}

.sc-reminder-read {
    margin-top: 7px;
    padding: 0;
    border: 0;
    background: transparent;
    color: #147bea;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
}

.sc-reminder-read:disabled {
    opacity: .6;
    cursor: wait;
}

.sc-reminder-empty {
    margin: 0;
    padding: 16px 14px;
    color: #71839b;
    font-size: 10px;
}

        .sc-doctor {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sc-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background:
                linear-gradient(
                    135deg,
                    #e2eef8,
                    #aac5db
                );
            display: flex;
            align-items: center;
            justify-content: center;
            color: #15354f;
            font-weight: 700;
            font-size: 10px;
            overflow: hidden;
        }

        .sc-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sc-doctor-info {
            line-height: 1.05;
        }

        .sc-doctor-name {
            font-size: 9px;
            font-weight: 700;
            color: #152d45;
        }

        .sc-doctor-role {
            font-size: 7px;
            color: #8392a0;
            margin-top: 3px;
        }

        .sc-chevron {
            width: 12px;
            height: 12px;
            color: #425a6f;
        }

        /* =========================================================
           CONTENT
           ========================================================= */

        .sc-content {
            padding: 10px 12px 16px;
        }

        .sc-dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) var(--right-width);
            gap: 10px;
            max-width: 1280px;
            margin: 0 auto;
        }

        .sc-primary {
            min-width: 0;
        }



/* =========================================================
   WELCOME BANNER
   ========================================================= */

.sc-welcome {
    width: 100%;
    height: 127px;
    min-height: 127px;
    max-height: 127px;

    box-sizing: border-box;
    border: 1px solid #d8ebf7;
    border-radius: 9px;
    overflow: hidden;
    position: relative;
    isolation: isolate;
    padding: 14px 18px;

    /* Dental background with readable text area */
    background-color: #dff2ff;
    background-image:
        linear-gradient(
            90deg,
            rgba(223, 242, 255, 0.98) 0%,
            rgba(223, 242, 255, 0.94) 28%,
            rgba(223, 242, 255, 0.76) 40%,
            rgba(223, 242, 255, 0.18) 58%,
            rgba(223, 242, 255, 0.02) 100%
        ),
        url("/images/dental-hero-banner.png");

    background-size: 100% 100%, contain;
    background-position: center, right center;
    background-repeat: no-repeat;
}

/* Welcome content */
.sc-welcome-content {
    position: relative;
    z-index: 2;
    max-width: 48%;
}

.sc-welcome-small {
    font-size: 13px;
    font-weight: 700;
    color: #17344f;
    margin-bottom: 2px;
}

.sc-welcome-title {
    font-size: 19px;
    font-weight: 750;
    letter-spacing: -0.35px;
    margin: 0;
    color: #0b2a47;
}

.sc-wave {
    display: inline-block;
    margin-left: 4px;
    font-size: 18px;
}

.sc-welcome-description {
    margin: 4px 0 10px;
    font-size: 9.5px;
    line-height: 1.4;
    color: #38546c;
}

.sc-date-line {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 8px;
    line-height: 1.4;
    color: #36546d;
}

.sc-date-line svg {
    width: 13px;
    height: 13px;
    flex-shrink: 0;
}

/* The dental image already contains the decorations */
.sc-welcome-decoration,
.sc-tooth-hero,
.sc-dental-tools,
.sc-hero-message {
    display: none;
}

/* =========================================================
   WELCOME BANNER — MOBILE
   ========================================================= */

@media (max-width: 600px) {
    .sc-welcome {
        height: 137px;
        min-height: 137px;
        max-height: 137px;
        padding: 12px;

        background-position: center, right center;
    }

    .sc-welcome-content {
        max-width: 62%;
    }

    .sc-welcome-small {
        font-size: 12px;
    }

    .sc-welcome-title {
        font-size: 17px;
    }

    .sc-welcome-description {
        font-size: 9px;
        margin-bottom: 8px;
    }

    .sc-date-line {
        font-size: 8px;
    }
}


        

        /* =========================================================
           STATISTICS
           ========================================================= */

        .sc-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 9px;
            margin-top: 10px;
        }

        .sc-stat {
            min-height: 99px;
            padding: 11px;
            border-radius: 9px;
            border: 1px solid rgba(0,0,0,.025);
            position: relative;
        }

        .sc-stat-blue {
            background: #eaf5ff;
        }

        .sc-stat-green {
            background: #e9faf5;
        }

        .sc-stat-purple {
            background: #f2efff;
        }

        .sc-stat-orange {
            background: #fff5e9;
        }

        .sc-stat-top {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .sc-stat-icon {
            width: 35px;
            height: 35px;
            flex: 0 0 35px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sc-stat-blue .sc-stat-icon {
            background: #d7ecff;
            color: #1475d1;
        }

        .sc-stat-green .sc-stat-icon {
            background: #d3f4e9;
            color: #13a779;
        }

        .sc-stat-purple .sc-stat-icon {
            background: #e5dfff;
            color: #6748d2;
        }

        .sc-stat-orange .sc-stat-icon {
            background: #ffe9ca;
            color: #e47a0f;
        }

        .sc-stat-icon svg {
            width: 18px;
            height: 18px;
        }

        .sc-stat-label {
            font-size: 8.5px;
            color: #41566b;
            font-weight: 600;
        }

        .sc-stat-value {
            font-size: 18px;
            line-height: 1;
            font-weight: 800;
            margin: 6px 0 7px 44px;
            color: #102b45;
            letter-spacing: -.5px;
        }

        .sc-stat-growth {
            margin-left: 44px;
            font-size: 7.5px;
            color: #16a878;
            font-weight: 700;
        }

        .sc-stat-period {
            color: #6c7d8d;
            font-weight: 400;
            display: block;
            margin-top: 2px;
        }

        /* =========================================================
           LOWER CONTENT GRID
           ========================================================= */

        .sc-middle-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.72fr) minmax(190px, .95fr);
            gap: 10px;
            margin-top: 10px;
        }

        .sc-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 9px;
            box-shadow: var(--shadow);
        }

        .sc-card-header {
            height: 39px;
            padding: 0 13px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #edf1f5;
        }

        .sc-card-title {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #17324c;
            font-size: 9px;
            font-weight: 750;
        }

        .sc-card-title svg {
            width: 14px;
            height: 14px;
        }

        .sc-view-all {
            font-size: 7px;
            color: #687b8d;
        }

        .sc-periods {
            display: flex;
            gap: 4px;
        }

        .sc-period {
            border: 0;
            padding: 4px 7px;
            border-radius: 5px;
            background: transparent;
            color: #708396;
            font-size: 6.5px;
        }

        .sc-period.active {
            color: #237aca;
            background: #e7f3ff;
            font-weight: 700;
        }

        /* =========================================================
           CHART
           ========================================================= */

        .sc-chart-card {
            height: 194px;
        }

        .sc-chart-body {
            padding: 8px 11px 8px;
        }

        .sc-chart-legend {
            display: flex;
            gap: 14px;
            margin: 0 0 3px 22px;
        }

        .sc-legend-item {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 6.5px;
            color: #52697d;
        }

        .sc-legend-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .sc-dot-blue {
            background: #2684db;
        }

        .sc-dot-green {
            background: #20ae87;
        }

        .sc-chart-svg {
            width: 100%;
            height: 120px;
            display: block;
        }

        /* =========================================================
           UPCOMING APPOINTMENTS
           ========================================================= */

        .sc-upcoming-card {
            min-height: 194px;
        }

        .sc-appointments {
            padding: 5px 12px 7px;
        }

        .sc-appointment {
            min-height: 30px;
            display: grid;
            grid-template-columns: 37px 25px 1fr auto;
            align-items: center;
            gap: 5px;
        }

        .sc-time {
            font-size: 7px;
            color: #17334c;
            font-weight: 700;
        }

        .sc-person-avatar {
            width: 23px;
            height: 23px;
            border-radius: 50%;
            background: linear-gradient(135deg,#d7e8f4,#aec8dc);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #143752;
            font-size: 7px;
            font-weight: 800;
            overflow: hidden;
        }

        .sc-person-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sc-person-name {
            font-size: 7.2px;
            color: #18354e;
            font-weight: 700;
            line-height: 1.1;
        }

        .sc-person-type {
            font-size: 6.2px;
            color: #81909d;
            margin-top: 2px;
        }

        .sc-status {
            font-size: 5.8px;
            padding: 3px 6px;
            border-radius: 10px;
            white-space: nowrap;
        }

        .sc-status.confirmed {
            background: #dff7ee;
            color: #12a172;
        }

        .sc-status.scheduled {
            background: #e4f1ff;
            color: #2b80cf;
        }

        .sc-status.pending {
            background: #fff0d9;
            color: #dc8b20;
        }

        /* =========================================================
           RECENT PATIENTS
           ========================================================= */

        .sc-bottom-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.72fr) minmax(190px, .95fr);
            gap: 10px;
            margin-top: 10px;
        }

        .sc-patients-card {
            min-height: 170px;
        }

        .sc-table-wrap {
            padding: 4px 10px 8px;
            overflow-x: auto;
        }

        .sc-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 450px;
        }

        .sc-table th {
            height: 23px;
            text-align: left;
            font-size: 6.2px;
            color: #8493a1;
            font-weight: 600;
            border-bottom: 1px solid #edf1f5;
        }

        .sc-table td {
            height: 26px;
            font-size: 6.5px;
            color: #40586d;
            border-bottom: 1px solid #f0f3f6;
        }

        .sc-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .sc-patient {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #203a52;
            font-weight: 650;
        }

        .sc-mini-avatar {
            width: 17px;
            height: 17px;
            border-radius: 50%;
            background: #dcebf5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5px;
            font-weight: 800;
            color: #1a4563;
        }

        .sc-active {
            color: #12a779;
            background: #ddf7ed;
            border-radius: 10px;
            padding: 3px 6px;
            font-size: 5.5px;
        }

        /* =========================================================
           QUICK ACTIONS
           ========================================================= */

        .sc-actions-card {
            min-height: 170px;
        }

        .sc-actions {
            padding: 9px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }

        .sc-action {
            min-height: 38px;
            border-radius: 8px;
            border: 1px solid #edf1f5;
            background: #fbfdfe;
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 5px 7px;
            transition: .2s ease;
        }

        .sc-action:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow);
        }

        .sc-action-icon {
            width: 25px;
            height: 25px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sc-action-icon svg {
            width: 13px;
            height: 13px;
        }

        .sc-action-text {
            font-size: 6.5px;
            font-weight: 650;
            color: #365067;
        }

        .action-blue {
            background: #e5f3ff;
            color: #1680d8;
        }

        .action-green {
            background: #e2f8ef;
            color: #13a477;
        }

        .action-purple {
            background: #eeeaff;
            color: #7658da;
        }

        .action-orange {
            background: #fff0df;
            color: #e88319;
        }

        .action-cyan {
            background: #e4f7f8;
            color: #2aa3a4;
        }

        .action-pink {
            background: #ffebf2;
            color: #e54e81;
        }

        /* =========================================================
           RIGHT COLUMN
           ========================================================= */

        .sc-right {
            min-width: 0;
        }

        .sc-calendar-card {
            min-height: 354px;
        }

        .sc-calendar-header {
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 13px;
        }

.sc-calendar-arrow {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;

    border: none;
    outline: none;
    background: transparent;

    padding: 0;
    margin: 0;

    color: #263f54;
    font-size: 18px;
    font-weight: 400;
    line-height: 1;

    cursor: pointer;
}

        .sc-calendar-month {
            font-size: 9px;
            font-weight: 750;
            color: #17334c;
        }

        .sc-calendar {
            padding: 0 10px;
        }

        .sc-calendar-days,
        .sc-calendar-dates {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
        }

        .sc-calendar-days {
            margin-bottom: 5px;
        }

        .sc-calendar-days span {
            font-size: 6px;
            color: #708394;
            font-weight: 600;
        }

        .sc-calendar-dates {
            row-gap: 2px;
        }

        .sc-calendar-dates span {
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 7px;
            color: #445b70;
        }

        .sc-calendar-dates span.muted {
            color: #c5ced6;
        }

        .sc-calendar-dates span.today {
            width: 23px;
            height: 23px;
            margin: -1px auto 0;
            border-radius: 50%;
            color: #fff;
            background: #2a87df;
            box-shadow: 0 3px 7px rgba(42,135,223,.22);
        }

        .sc-schedule {
            margin-top: 5px;
            border-top: 1px solid #edf1f5;
            padding: 9px 11px 7px;
        }

        .sc-schedule-title {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 7.5px;
            font-weight: 750;
            color: #17334c;
            margin-bottom: 5px;
        }

        .sc-schedule-title svg {
            width: 12px;
            height: 12px;
        }

        .sc-schedule-row {
            display: grid;
            grid-template-columns: 36px 1fr 8px;
            min-height: 24px;
            align-items: center;
        }

        .sc-schedule-time {
            font-size: 6.5px;
            color: #526a7d;
            font-weight: 700;
        }

        .sc-schedule-name {
            font-size: 6.7px;
            color: #526679;
        }

        .sc-schedule-status {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #247dd2;
        }

        .sc-schedule-status.done {
            background: #21a77e;
        }

        /* =========================================================
           PROMOTIONAL CARD
           ========================================================= */

        .sc-promo {
            margin-top: 10px;
            min-height: 275px;
            position: relative;
            overflow: hidden;
            border-radius: 9px;
            background:
                linear-gradient(
                    180deg,
                    #d8effd 0%,
                    #c4e4f4 100%
                );
            border: 1px solid #d8e9f3;
        }

        .sc-promo-content {
            position: relative;
            z-index: 3;
            padding: 39px 13px 0;
            width: 65%;
        }

        .sc-promo-title {
            font-size: 16px;
            line-height: 1.05;
            font-weight: 800;
            color: #0c2943;
            margin: 0 0 10px;
        }

        .sc-promo-text {
            font-size: 7px;
            line-height: 1.45;
            color: #31536d;
            margin-bottom: 12px;
        }

        .sc-promo-button {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 10px;
            border-radius: 5px;
            background: #103657;
            color: #fff;
            font-size: 6.5px;
            font-weight: 650;
        }

        .sc-promo-button svg {
            width: 9px;
            height: 9px;
        }

        .sc-promo-doctor {
            position: absolute;
            right: -8px;
            bottom: -1px;
            width: 68%;
            height: 67%;
            z-index: 2;
            background:
                radial-gradient(
                    ellipse at 50% 50%,
                    rgba(255,255,255,.88) 0%,
                    rgba(222,243,253,.3) 62%,
                    transparent 70%
                );
        }

        .sc-promo-person {
            position: absolute;
            right: 1px;
            bottom: -12px;
            width: 125px;
            height: 170px;
            border-radius: 70px 70px 0 0;
            background:
                linear-gradient(
                    145deg,
                    #edf7fb,
                    #fff
                );
        }

        .sc-promo-face {
            position: absolute;
            width: 61px;
            height: 73px;
            border-radius: 48% 48% 44% 44%;
            right: 34px;
            top: 4px;
            background:
                linear-gradient(
                    145deg,
                    #f5d5bf,
                    #e6b69c
                );
        }

        .sc-promo-hair {
            position: absolute;
            right: 28px;
            top: -2px;
            width: 74px;
            height: 56px;
            border-radius: 50% 55% 30% 25%;
            background: #49352d;
            transform: rotate(-7deg);
        }

        .sc-promo-mask {
            position: absolute;
            right: 28px;
            top: 53px;
            width: 68px;
            height: 26px;
            border-radius: 4px;
            background: rgba(177,221,234,.88);
            transform: rotate(4deg);
        }

        .sc-promo-mask:before,
        .sc-promo-mask:after {
            content: "";
            position: absolute;
            top: 7px;
            width: 18px;
            height: 1px;
            background: #88b8c9;
        }

        .sc-promo-mask:before {
            left: -15px;
        }

        .sc-promo-mask:after {
            right: -15px;
        }

        /* =========================================================
           REVENUE CARD
           ========================================================= */

        .sc-revenue-card {
            margin-top: 10px;
            padding-bottom: 10px;
        }

        .sc-revenue-content {
            padding: 10px 13px;
        }

        .sc-revenue-value {
            font-size: 18px;
            font-weight: 800;
            color: #102d48;
            margin-bottom: 2px;
        }

        .sc-revenue-change {
            font-size: 7px;
            color: #16a778;
            font-weight: 700;
        }

        .sc-revenue-bars {
            height: 55px;
            margin-top: 9px;
            display: flex;
            align-items: flex-end;
            gap: 5px;
        }

        .sc-bar {
            flex: 1;
            border-radius: 3px 3px 0 0;
            background: #d8ecfa;
        }

        .sc-bar.active {
            background: #328bd6;
        }

        .sc-revenue-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 4px;
            color: #8493a1;
            font-size: 5.5px;
        }

        /* =========================================================
           OVERLAY / MOBILE
           ========================================================= */

        .sc-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(5,22,38,.45);
            z-index: 90;
        }

        /* =========================================================
           RESPONSIVE
           ========================================================= */

        @media (max-width: 1100px) {
            :root {
                --sidebar-width: 175px;
                --right-width: 195px;
            }

            .sc-dashboard-grid {
                grid-template-columns: minmax(0, 1fr) 195px;
            }

            .sc-stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .sc-welcome-content {
                max-width: 55%;
            }
        }

        @media (max-width: 850px) {
            :root {
                --sidebar-width: 0px;
            }

            .sc-sidebar {
                width: 230px;
                min-width: 230px;
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .sc-sidebar.open {
                transform: translateX(0);
            }

            .sc-main {
                width: 100%;
                margin-left: 0;
            }

            .sc-mobile-toggle {
                display: flex;
            }

            .sc-topbar {
                gap: 10px;
                padding: 0 12px;
            }

            .sc-search {
                flex: 1;
                max-width: 330px;
            }

            .sc-overlay.open {
                display: block;
            }

            .sc-dashboard-grid {
                grid-template-columns: 1fr;
            }

            .sc-right {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .sc-calendar-card {
                min-height: 0;
            }

            .sc-promo {
                margin-top: 0;
            }

            .sc-revenue-card {
                margin-top: 10px;
            }
        }

        @media (max-width: 650px) {
            .sc-content {
                padding: 8px;
            }

            .sc-topbar {
                height: 52px;
            }

            .sc-search {
                width: auto;
                min-width: 0;
            }

            .sc-top-right {
                gap: 9px;
            }

            .sc-doctor-info,
            .sc-chevron {
                display: none;
            }

            .sc-welcome {
                min-height: 155px;
                padding: 15px;
            }

            .sc-welcome-content {
                max-width: 80%;
            }

            .sc-welcome-decoration {
                width: 65%;
                opacity: .65;
            }

            .sc-hero-message {
                font-size: 12px;
                right: 0;
                top: 45px;
            }

            .sc-tooth-hero {
                right: 25%;
                width: 62px;
                height: 62px;
            }

            .sc-stats {
                grid-template-columns: 1fr 1fr;
                gap: 7px;
            }

            .sc-stat {
                min-height: 95px;
            }

            .sc-stat-value {
                font-size: 16px;
            }

            .sc-middle-grid,
            .sc-bottom-grid {
                grid-template-columns: 1fr;
            }

            .sc-chart-card {
                height: auto;
                min-height: 205px;
            }

            .sc-upcoming-card {
                min-height: auto;
            }

            .sc-right {
                display: block;
            }

            .sc-promo {
                margin-top: 10px;
            }

            .sc-calendar-card {
                min-height: 340px;
            }

            .sc-actions {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 430px) {
            .sc-stats {
                grid-template-columns: 1fr;
            }

            .sc-stat {
                min-height: 87px;
            }

            .sc-stat-value {
                font-size: 17px;
            }

            .sc-welcome-title {
                font-size: 17px;
            }

            .sc-welcome-description {
                max-width: 180px;
            }

            .sc-search {
                height: 30px;
            }

            .sc-top-icon {
                display: none;
            }
        }
        /* =========================================================
   DARK MODE
   ========================================================= */

/* =========================================================
   SMILECARE - PROPER DARK MODE
   ========================================================= */

body.dark-mode {
    background: #081521;
    color: #e8f1f7;
}

/* Main application */
body.dark-mode .sc-app {
    background: #081521;
    color: #e8f1f7;
}

/* =========================================================
   SIDEBAR
   ========================================================= */

body.dark-mode .sc-sidebar {
    background: #071b2d;
    border-right-color: #19354a;
}

body.dark-mode .sc-brand-name {
    color: #ffffff;
}

body.dark-mode .sc-brand-sub {
    color: #91aabd;
}

body.dark-mode .sc-nav-item {
    color: #b8cad8;
}

body.dark-mode .sc-nav-item:hover {
    background: #12324b;
    color: #ffffff;
}

body.dark-mode .sc-nav-item.active {
    background: #1478d4;
    color: #ffffff;
}

body.dark-mode .sc-nav-icon {
    color: inherit;
}

/* Sidebar bottom */
body.dark-mode .sc-sidebar-bottom,
body.dark-mode .sc-sidebar-footer {
    color: #8faabd;
}

/* =========================================================
   TOPBAR
   ========================================================= */

body.dark-mode .sc-topbar {
    background: #0b1d2d;
    border-bottom-color: #1d3548;
}

body.dark-mode .sc-search {
    background: #142b3e;
    border-color: #203d52;
}

body.dark-mode .sc-search svg {
    color: #91aabd;
}

body.dark-mode .sc-search input {
    color: #e8f1f7;
}

body.dark-mode .sc-search input::placeholder {
    color: #71899b;
}

body.dark-mode .sc-top-icon {
    color: #e4eef5;
    background: transparent !important;
}

body.dark-mode .sc-top-icon:hover {
    color: #55aaf5;
    background: transparent !important;
}

body.dark-mode .sc-reminder-panel {
    border-color: #29465d;
    background: #112a3c;
    color: #e8f1f7;
}

body.dark-mode .sc-reminder-panel-head {
    border-color: #29465d;
    background: #112a3c;
}

body.dark-mode .sc-reminder-item {
    border-color: #29465d;
}

body.dark-mode .sc-reminder-item.is-unread {
    background: #18354b;
}

body.dark-mode .sc-reminder-item p,
body.dark-mode .sc-reminder-panel-head span,
body.dark-mode .sc-reminder-read-label,
body.dark-mode .sc-reminder-empty {
    color: #a8bdca;
}

body.dark-mode .sc-doctor-name {
    color: #eaf3f8;
}

body.dark-mode .sc-doctor-role {
    color: #8299aa;
}

body.dark-mode .sc-chevron {
    color: #a7bac8;
}

/* Avatar */
body.dark-mode .sc-avatar {
    background: #d9e8f2;
    color: #24435b;
}

/* =========================================================
   MAIN CONTENT
   ========================================================= */

body.dark-mode .sc-content {
    background: #081521;
}



/* =========================================================
   WELCOME BANNER — DARK MODE
   ========================================================= */

body.dark-mode .sc-welcome {
    background-color: #0b2b43 !important;

    background-image:
        linear-gradient(
            90deg,
            rgba(11, 43, 67, 0.98) 0%,
            rgba(11, 43, 67, 0.95) 32%,
            rgba(11, 43, 67, 0.78) 48%,
            rgba(11, 43, 67, 0.25) 68%,
            rgba(11, 43, 67, 0.05) 100%
        ),
        url("/images/dental-dark-banner.png") !important;

    background-size: 100% 100%, auto 100% !important;
    background-position: center, right center !important;
    background-repeat: no-repeat !important;

    border: 1px solid #28516b !important;
}

body.dark-mode .sc-welcome-small {
    color: #dcebf3 !important;
}

body.dark-mode .sc-welcome-title {
    color: #ffffff !important;
}

body.dark-mode .sc-welcome-description {
    color: #b8cfdd !important;
}

body.dark-mode .sc-date-line {
    color: #b5cad8 !important;
}

body.dark-mode .sc-date-line svg {
    color: #a8c3d2 !important;
}

body.dark-mode .sc-hero-message {
    color: #f0f7fa !important;
}

body.dark-mode .sc-wave {
    filter: brightness(1.15);
}

body.dark-mode .sc-welcome-decoration {
    opacity: .75;
}


/* =========================================================
   STATISTICS CARDS
   ========================================================= */

body.dark-mode .sc-stat {
    border-color: #294459;
}

body.dark-mode .sc-stat-blue {
    background: #10314c;
}

body.dark-mode .sc-stat-green {
    background: #0d352f;
}

body.dark-mode .sc-stat-purple {
    background: #27213f;
}

body.dark-mode .sc-stat-orange {
    background: #3a2b19;
}

/* Stat icons */
body.dark-mode .sc-stat-blue .sc-stat-icon {
    background: #cfe8ff;
    color: #1678d2;
}

body.dark-mode .sc-stat-green .sc-stat-icon {
    background: #c9f0e4;
    color: #079a72;
}

body.dark-mode .sc-stat-purple .sc-stat-icon {
    background: #ddd5ff;
    color: #6748d2;
}

body.dark-mode .sc-stat-orange .sc-stat-icon {
    background: #ffe4bd;
    color: #dc7610;
}

/* Stat text */
body.dark-mode .sc-stat-label {
    color: #c2d3df;
}

body.dark-mode .sc-stat-value {
    color: #f5f9fb;
}

body.dark-mode .sc-stat-growth {
    color: #36c59a;
}

body.dark-mode .sc-stat-period {
    color: #91a6b5;
}

/* =========================================================
   ALL WHITE CARDS
   ========================================================= */

body.dark-mode .sc-card {
    background: #102538;
    border-color: #294357;
    box-shadow: 0 3px 12px rgba(0,0,0,.18);
}

/* Card headers */
body.dark-mode .sc-card-header {
    border-bottom-color: #294357;
}

body.dark-mode .sc-card-title {
    color: #e8f1f6;
}

body.dark-mode .sc-card-title svg {
    color: #c6d8e4;
}

body.dark-mode .sc-view-all {
    color: #74baf1;
}

/* =========================================================
   PERIOD BUTTONS
   ========================================================= */

body.dark-mode .sc-period {
    color: #8199aa;
}

body.dark-mode .sc-period:hover {
    color: #cfe1ec;
}

body.dark-mode .sc-period.active {
    color: #2b8de0;
    background: #dceeff;
}

/* =========================================================
   CHART
   ========================================================= */

body.dark-mode .sc-legend-item {
    color: #a5bac9;
}

body.dark-mode .sc-chart-svg text {
    fill: #8ea5b5;
}

body.dark-mode .sc-chart-svg line {
    stroke: #294356;
}

body.dark-mode .sc-chart-svg .grid-line {
    stroke: #294356;
}

/* =========================================================
   UPCOMING APPOINTMENTS
   ========================================================= */

body.dark-mode .sc-upcoming-item {
    border-bottom-color: #294357;
}

body.dark-mode .sc-upcoming-time {
    color: #dce8ef;
}

body.dark-mode .sc-upcoming-name {
    color: #e9f2f7;
}

body.dark-mode .sc-upcoming-type {
    color: #8199aa;
}

/* Patient initials */
body.dark-mode .sc-patient-avatar {
    background: #d4e4ee;
    color: #26475f;
}

/* =========================================================
   STATUS BADGES
   ========================================================= */

body.dark-mode .sc-confirmed {
    background: #c9f1e4;
    color: #087b5c;
}

body.dark-mode .sc-scheduled {
    background: #dceeff;
    color: #1774c5;
}

body.dark-mode .sc-pending {
    background: #ffebca;
    color: #c8750e;
}

/* =========================================================
   RECENT PATIENTS
   ========================================================= */

body.dark-mode .sc-patients-card table {
    color: #dce8ef;
}

body.dark-mode .sc-patients-card th {
    color: #8da4b5;
    border-bottom-color: #294357;
}

body.dark-mode .sc-patients-card td {
    color: #c8d7e1;
    border-bottom-color: #243d50;
}

body.dark-mode .sc-patients-card tr:hover {
    background: #142f43;
}

body.dark-mode .sc-patient-name {
    color: #e6f0f5;
}

/* Active badge */
body.dark-mode .sc-active {
    background: #c9f1e4;
    color: #087b5c;
}

/* =========================================================
   QUICK ACTIONS
   ========================================================= */

body.dark-mode .sc-action {
    background: #142d40;
    border-color: #294357;
}

body.dark-mode .sc-action:hover {
    background: #18364b;
    box-shadow: 0 4px 12px rgba(0,0,0,.2);
}

body.dark-mode .sc-action-text {
    color: #dce8ef;
}

/* Keep colorful action icons */
body.dark-mode .action-blue {
    background: #dceeff;
    color: #1478d1;
}

body.dark-mode .action-green {
    background: #d8f4e9;
    color: #0c9a72;
}

body.dark-mode .action-purple {
    background: #e7e0ff;
    color: #6b4bd3;
}

body.dark-mode .action-orange {
    background: #ffebd0;
    color: #df7911;
}

body.dark-mode .action-cyan {
    background: #daf3f4;
    color: #299c9e;
}

body.dark-mode .action-pink {
    background: #ffe1ec;
    color: #dd4c7e;
}

/* =========================================================
   RIGHT COLUMN - CALENDAR
   ========================================================= */

body.dark-mode .sc-calendar-card {
    background: #102538;
    border-color: #294357;
}

body.dark-mode .sc-calendar-header {
    border-bottom-color: #294357;
}

body.dark-mode .sc-calendar-arrow {
    color: #c7d8e3;
}

body.dark-mode .sc-calendar-month {
    color: #e7f0f5;
}

body.dark-mode .sc-calendar-days {
    color: #8299aa;
}

body.dark-mode .sc-calendar-day {
    color: #b9cad6;
}

body.dark-mode .sc-calendar-day:hover {
    background: #19384e;
}

body.dark-mode .sc-calendar-day.active {
    background: #2585dc;
    color: #ffffff;
}

/* =========================================================
   TODAY'S SCHEDULE
   ========================================================= */

body.dark-mode .sc-schedule-title {
    color: #e5eff4;
}

body.dark-mode .sc-schedule-item {
    border-bottom-color: #294357;
}

body.dark-mode .sc-schedule-time {
    color: #a7bbc9;
}

body.dark-mode .sc-schedule-name {
    color: #dce8ef;
}


/* PROMOTIONAL CARD */
.sc-promo {
    position: relative;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    width: 100%;
    height: 275px;
    min-height: 275px;
    overflow: hidden;
    border-radius: 12px;
    background: #eaf6fc;
    box-sizing: border-box;
    isolation: isolate;
}

/* LEFT CONTENT */
.sc-promo-content {
    position: relative;
    z-index: 2;
    width: 58%;
    padding: 40px 0 20px 18px;
    box-sizing: border-box;
}

.sc-promo-title {
    margin: 0 0 12px;
    color: #142f50;
    font-size: 20px;
    font-weight: 750;
    line-height: 1.2;
    letter-spacing: -0.4px;
}

.sc-promo-text {
    margin: 0 0 17px;
    color: #344c64;
    font-size: 10px;
    font-weight: 400;
    line-height: 1.55;
}

/* APPOINTMENT BUTTON */
.sc-promo-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    min-height: 25px;
    padding: 0 12px;
    border-radius: 30px;
    background: #174b78;
    color: #ffffff;
    font-size: 9px;
    font-weight: 500;
    text-decoration: none;
    white-space: nowrap;
    transition: background 0.2s ease;
}

.sc-promo-button:hover {
    background: #103756;
    color: #ffffff;
}

.sc-promo-button svg {
    width: 11px;
    height: 11px;
    flex-shrink: 0;
}

/* DENTIST IMAGE */
.sc-promo-doctor {
    position: absolute;
    right: 0;
    bottom: 0;
    z-index: 1;
    width: 53%;
    height: 100%;
    overflow: hidden;
    pointer-events: none;
}

.sc-promo-image {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: 55% center;
}

/* RESPONSIVE */
@media (max-width: 480px) {
    .sc-promo {
        height: 275px;
        min-height: 275px;
    }

    .sc-promo-content {
        width: 65%;
        padding: 40px 0 18px 15px;
    }

    .sc-promo-title {
        font-size: 19px;
        line-height: 1.2;
    }

    .sc-promo-text {
        font-size: 9px;
    }

    .sc-promo-doctor {
        width: 55%;
    }

    .sc-promo-image {
        object-position: 55% center;
    }
}



/* =========================================================
   REVENUE SUMMARY
   ========================================================= */

body.dark-mode .sc-revenue-card {
    background: #102538;
    border-color: #294357;
}

body.dark-mode .sc-revenue-title {
    color: #e8f1f6;
}

body.dark-mode .sc-revenue-value {
    color: #f5f9fb;
}

body.dark-mode .sc-revenue-label {
    color: #8ea5b5;
}

/* =========================================================
   GENERAL TEXT FIX
   ========================================================= */

body.dark-mode a {
    color: inherit;
}

body.dark-mode hr {
    border-color: #294357;
}

/* =========================================================
   SMOOTH TRANSITION
   ========================================================= */

body,
.sc-app,
.sc-sidebar,
.sc-topbar,
.sc-content,
.sc-welcome,
.sc-stat,
.sc-card,
.sc-action,
.sc-calendar-card,
.sc-promo,
.sc-search {
    transition:
        background-color .25s ease,
        color .25s ease,
        border-color .25s ease;
}

/* =========================================================
   SMILECARE FINAL DARK MODE + RESPONSIVE FIX
   ========================================================= */

/* ---------------------------------------------------------
   GLOBAL DARK THEME
   --------------------------------------------------------- */

body.dark-mode {
    background: #071521 !important;
    color: #eaf3f8 !important;
}

body.dark-mode .sc-app {
    background: #071521 !important;
    color: #eaf3f8 !important;
}

body.dark-mode .sc-main {
    background: #071521 !important;
}

body.dark-mode .sc-content {
    background: #071521 !important;
}

/* ---------------------------------------------------------
   SIDEBAR
   --------------------------------------------------------- */

body.dark-mode .sc-sidebar {
    background: linear-gradient(
        180deg,
        #061a2c 0%,
        #082842 52%,
        #061a2c 100%
    ) !important;

    border-right: 1px solid #16364c;
}

body.dark-mode .sc-brand-name {
    color: #ffffff !important;
}

body.dark-mode .sc-brand-sub {
    color: #91aabc !important;
}

body.dark-mode .sc-nav-item {
    color: #b9cbd7 !important;
}

body.dark-mode .sc-nav-item:hover {
    background: #123650 !important;
    color: #ffffff !important;
}

body.dark-mode .sc-nav-item.active {
    background: #167bd7 !important;
    color: #ffffff !important;
}

body.dark-mode .sc-nav-icon {
    color: inherit !important;
}

/* ---------------------------------------------------------
   TOPBAR
   --------------------------------------------------------- */

body.dark-mode .sc-topbar {
    background: #091b2b !important;
    border-bottom: 1px solid #1b3549 !important;
}

body.dark-mode .sc-search {
    background: #132a3d !important;
    border-color: #1f4057 !important;
}

body.dark-mode .sc-search svg {
    color: #8da7b8 !important;
}

body.dark-mode .sc-search input {
    color: #e8f1f6 !important;
}

body.dark-mode .sc-search input::placeholder {
    color: #7891a3 !important;
}

body.dark-mode .sc-top-icon {
    color: #dce9f1 !important;
    background: transparent !important;
    border: 0 !important;
}

body.dark-mode .sc-top-icon:hover {
    color: #5ab0f4 !important;
    background: transparent !important;
}

body.dark-mode .sc-doctor-name {
    color: #edf5f9 !important;
}

body.dark-mode .sc-doctor-role {
    color: #8099aa !important;
}

body.dark-mode .sc-chevron {
    color: #a8bdca !important;
}

body.dark-mode .sc-avatar {
    background: #d7e7f1 !important;
    color: #1c405b !important;
}

/* ---------------------------------------------------------
   WELCOME BANNER
   --------------------------------------------------------- */

body.dark-mode .sc-welcome {
    background-color: #12344d !important;

    background-image:
        linear-gradient(
            90deg,
            rgba(8, 29, 45, 0.97) 0%,
            rgba(8, 29, 45, 0.91) 30%,
            rgba(8, 29, 45, 0.76) 42%,
            rgba(8, 29, 45, 0.30) 60%,
            rgba(8, 29, 45, 0.08) 100%
        ),
        url("/images/dental-dark-banner.png") !important;

    background-size: 100% 100%, contain !important;
    background-position: center, right center !important;
    background-repeat: no-repeat !important;

    border: 1px solid #2a5872 !important;
}

body.dark-mode .sc-welcome-small {
    color: #dcebf3 !important;
}

body.dark-mode .sc-welcome-title {
    color: #ffffff !important;
}

body.dark-mode .sc-welcome-description {
    color: #b8cfdd !important;
}

body.dark-mode .sc-date-line {
    color: #b5cad8 !important;
}

body.dark-mode .sc-date-line svg {
    color: #a8c3d2 !important;
}

body.dark-mode .sc-hero-message {
    color: #f0f7fa !important;
}

body.dark-mode .sc-wave {
    filter: brightness(1.15);
}

body.dark-mode .sc-welcome-decoration {
    opacity: .75;
}

/* ---------------------------------------------------------
   STATISTICS
   --------------------------------------------------------- */

body.dark-mode .sc-stat {
    border: 1px solid #29465b !important;
    box-shadow: 0 4px 14px rgba(0,0,0,.16) !important;
}

body.dark-mode .sc-stat-blue {
    background: #103450 !important;
}

body.dark-mode .sc-stat-green {
    background: #0d3731 !important;
}

body.dark-mode .sc-stat-purple {
    background: #282342 !important;
}

body.dark-mode .sc-stat-orange {
    background: #3a2c1b !important;
}

body.dark-mode .sc-stat-label {
    color: #c7d8e2 !important;
}

body.dark-mode .sc-stat-value {
    color: #ffffff !important;
}

body.dark-mode .sc-stat-growth {
    color: #32c79a !important;
}

body.dark-mode .sc-stat-period {
    color: #8fa6b5 !important;
}

/* ---------------------------------------------------------
   STAT ICONS
   --------------------------------------------------------- */

body.dark-mode .sc-stat-icon {
    border-color: transparent !important;
}

body.dark-mode .sc-stat-blue .sc-stat-icon {
    background: #d8ecff !important;
    color: #147bd2 !important;
}

body.dark-mode .sc-stat-green .sc-stat-icon {
    background: #d0f3e7 !important;
    color: #079c72 !important;
}

body.dark-mode .sc-stat-purple .sc-stat-icon {
    background: #e2dcff !important;
    color: #6849d4 !important;
}

body.dark-mode .sc-stat-orange .sc-stat-icon {
    background: #ffe7c2 !important;
    color: #df7810 !important;
}

/* ---------------------------------------------------------
   GENERAL CARDS
   --------------------------------------------------------- */

body.dark-mode .sc-card {
    background: #10283b !important;
    border: 1px solid #29465b !important;
    box-shadow: 0 4px 16px rgba(0,0,0,.18) !important;
}

body.dark-mode .sc-card-header {
    border-bottom-color: #29465b !important;
}

body.dark-mode .sc-card-title {
    color: #edf5f9 !important;
}

body.dark-mode .sc-card-title svg {
    color: #b9cfdb !important;
}

body.dark-mode .sc-view-all {
    color: #72baf2 !important;
}

/* ---------------------------------------------------------
   PERIOD FILTER
   --------------------------------------------------------- */

body.dark-mode .sc-period {
    color: #7f98aa !important;
}

body.dark-mode .sc-period:hover {
    color: #c6d9e5 !important;
}

body.dark-mode .sc-period.active {
    background: #dceeff !important;
    color: #1975c7 !important;
}

/* ---------------------------------------------------------
   CHART - IMPORTANT
   --------------------------------------------------------- */

/* Grid lines */
body.dark-mode .sc-chart-svg line {
    stroke: #2a4559 !important;
}

/* Chart text */
body.dark-mode .sc-chart-svg text {
    fill: #91a7b5 !important;
}

/* Chart axes */
body.dark-mode .sc-chart-svg path {
    /* don't override line colors globally */
}

/* Keep blue chart line */
body.dark-mode .sc-chart-svg .chart-blue {
    stroke: #3d98ee !important;
}

/* Keep green chart line */
body.dark-mode .sc-chart-svg .chart-green {
    stroke: #20b991 !important;
}

/* ---------------------------------------------------------
   LEGEND
   --------------------------------------------------------- */

body.dark-mode .sc-legend {
    color: #9eb2c0 !important;
}

body.dark-mode .sc-legend-item {
    color: #9eb2c0 !important;
}

/* ---------------------------------------------------------
   UPCOMING APPOINTMENTS
   --------------------------------------------------------- */

body.dark-mode .sc-upcoming-card {
    background: #10283b !important;
    border-color: #29465b !important;
}

body.dark-mode .sc-appointment {
    color: #dce8ef !important;
}

body.dark-mode .sc-time {
    color: #dce8ef !important;
}

body.dark-mode .sc-person-name {
    color: #e8f2f7 !important;
}

body.dark-mode .sc-person-type {
    color: #8299aa !important;
}

body.dark-mode .sc-person-avatar {
    background: linear-gradient(
        135deg,
        #d9e9f3,
        #abc8dc
    ) !important;

    color: #183b55 !important;
}

body.dark-mode .sc-status.confirmed {
    background: #c8f2e4 !important;
    color: #087b5d !important;
}

body.dark-mode .sc-status.scheduled {
    background: #dceeff !important;
    color: #1874c5 !important;
}

body.dark-mode .sc-status.pending {
    background: #ffebcc !important;
    color: #c97812 !important;
}

/* ---------------------------------------------------------
   RECENT PATIENTS
   --------------------------------------------------------- */

body.dark-mode .sc-patients-card {
    background: #10283b !important;
}

body.dark-mode .sc-table-wrap {
    color: #dce8ef !important;
}

body.dark-mode .sc-table th {
    color: #829aaa !important;
    border-bottom-color: #29465b !important;
}

body.dark-mode .sc-table td {
    color: #b9cbd7 !important;
    border-bottom-color: #243f52 !important;
}

body.dark-mode .sc-table tbody tr:hover {
    background: #14344a !important;
}

body.dark-mode .sc-patient {
    color: #e7f1f6 !important;
}

body.dark-mode .sc-mini-avatar {
    background: #d8e8f1 !important;
    color: #20445d !important;
}

body.dark-mode .sc-active {
    background: #c9f1e4 !important;
    color: #087b5d !important;
}

/* ---------------------------------------------------------
   QUICK ACTIONS
   --------------------------------------------------------- */

body.dark-mode .sc-actions-card {
    background: #10283b !important;
}

body.dark-mode .sc-action {
    background: #142f43 !important;
    border-color: #2b475b !important;
}

body.dark-mode .sc-action:hover {
    background: #19384d !important;
    border-color: #356079 !important;
}

body.dark-mode .sc-action-text {
    color: #e1edf3 !important;
}

/* Keep colorful action icons */
body.dark-mode .sc-action:nth-child(1) .sc-action-icon {
    background: #dceeff !important;
    color: #1478d2 !important;
}

body.dark-mode .sc-action:nth-child(2) .sc-action-icon {
    background: #d7f4e8 !important;
    color: #079b72 !important;
}

body.dark-mode .sc-action:nth-child(3) .sc-action-icon {
    background: #e4ddff !important;
    color: #6849d3 !important;
}

body.dark-mode .sc-action:nth-child(4) .sc-action-icon {
    background: #ffead0 !important;
    color: #df7810 !important;
}

body.dark-mode .sc-action:nth-child(5) .sc-action-icon {
    background: #d9f3f3 !important;
    color: #249b9d !important;
}

body.dark-mode .sc-action:nth-child(6) .sc-action-icon {
    background: #ffe1ec !important;
    color: #dc4d7e !important;
}

/* ---------------------------------------------------------
   CALENDAR
   --------------------------------------------------------- */

body.dark-mode .sc-calendar-card {
    background: #10283b !important;
    border-color: #29465b !important;
    box-shadow: 0 4px 16px rgba(0,0,0,.18) !important;
}

body.dark-mode .sc-calendar-header {
    border-bottom-color: #29465b !important;
}

body.dark-mode .sc-calendar-month {
    color: #edf5f9 !important;
}

body.dark-mode .sc-calendar-arrow {
    color: #d4e1e8 !important;
    background: transparent !important;
    border: none !important;
    outline: none !important;
}

body.dark-mode .sc-calendar-arrow:hover {
    background: transparent !important;
    color: #73c5ff !important;
}

body.dark-mode .sc-calendar-days {
    color: #829aaa !important;
}

body.dark-mode .sc-calendar-day {
    color: #b9cbd7 !important;
}

body.dark-mode .sc-calendar-day:hover {
    background: #19384d !important;
}

body.dark-mode .sc-calendar-day.active {
    background: #2587df !important;
    color: #ffffff !important;
}

/* ---------------------------------------------------------
   TODAY'S SCHEDULE
   --------------------------------------------------------- */

body.dark-mode .sc-schedule {
    border-top-color: #29465b !important;
}

body.dark-mode .sc-schedule-title {
    color: #edf5f9 !important;
}

body.dark-mode .sc-schedule-title svg {
    color: #b9ced9 !important;
}

body.dark-mode .sc-schedule-item {
    border-bottom-color: #243f52 !important;
}

body.dark-mode .sc-schedule-time {
    color: #b4c8d4 !important;
}

body.dark-mode .sc-schedule-name {
    color: #dce8ef !important;
}

/* ---------------------------------------------------------
   PROMO
   --------------------------------------------------------- */

body.dark-mode .sc-promo {
    background: #12334a !important;
    border-color: #2c536b !important;
}

body.dark-mode .sc-promo-title {
    color: #ffffff !important;
}

body.dark-mode .sc-promo-text {
    color: #b7ccd9 !important;
}

body.dark-mode .sc-promo-button {
    background: #0967a5 !important;
    color: #ffffff !important;
}

body.dark-mode .sc-promo-button:hover {
    background: #0878bd !important;
}

/* ---------------------------------------------------------
   REVENUE
   --------------------------------------------------------- */

body.dark-mode .sc-revenue-card {
    background: #10283b !important;
    border-color: #29465b !important;
}

body.dark-mode .sc-revenue-title {
    color: #edf5f9 !important;
}

body.dark-mode .sc-revenue-value {
    color: #ffffff !important;
}

body.dark-mode .sc-revenue-change {
    color: #32c79a !important;
}

body.dark-mode .sc-revenue-labels {
    color: #829aaa !important;
}

body.dark-mode .sc-bar {
    background: #25485e !important;
}

body.dark-mode .sc-bar.active {
    background: #318bd6 !important;
}

/* ---------------------------------------------------------
   BORDERS / DIVIDERS
   --------------------------------------------------------- */

body.dark-mode .sc-card,
body.dark-mode .sc-stat,
body.dark-mode .sc-calendar-card,
body.dark-mode .sc-promo,
body.dark-mode .sc-revenue-card {
    border-color: #29465b !important;
}

/* =========================================================
   RESPONSIVE DARK MODE
   ========================================================= */

/* Tablet */
@media (max-width: 850px) {

    body.dark-mode .sc-sidebar {
        box-shadow: 8px 0 30px rgba(0,0,0,.35);
    }

    body.dark-mode .sc-overlay.open {
        background: rgba(0,0,0,.62) !important;
    }

    body.dark-mode .sc-topbar {
        background: #091b2b !important;
    }

    body.dark-mode .sc-right {
        background: transparent !important;
    }

}

/* Mobile */
@media (max-width: 650px) {

    body.dark-mode .sc-content {
        background: #071521 !important;
    }


/* Keep the dark dental image visible on mobile */
body.dark-mode .sc-welcome {
    background-color: #0b2b43 !important;

    background-image:
        linear-gradient(
            90deg,
            rgba(11, 43, 67, 0.98) 0%,
            rgba(11, 43, 67, 0.88) 48%,
            rgba(11, 43, 67, 0.45) 75%,
            rgba(11, 43, 67, 0.20) 100%
        ),
        url("/images/dental-dark-banner.png") !important;

    background-size: 100% 100%, auto 100% !important;
    background-position: center, right center !important;
    background-repeat: no-repeat !important;
}


    body.dark-mode .sc-welcome-content {
        color: #ffffff !important;
    }

    body.dark-mode .sc-stat {
        min-width: 0;
    }

    body.dark-mode .sc-card {
        width: 100%;
    }

    body.dark-mode .sc-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    body.dark-mode .sc-table {
        min-width: 450px;
    }

    body.dark-mode .sc-calendar-card {
        min-height: 340px;
    }

}

/* Small phones */
@media (max-width: 430px) {

    /*
       IMPORTANT:
       Keep notification + dark mode visible.
       The original CSS hides .sc-top-icon here.
    */

    body.dark-mode .sc-top-icon {
        display: flex !important;
        width: 28px !important;
        height: 28px !important;
        flex-shrink: 0;
    }

    body.dark-mode .sc-top-icon svg {
        width: 17px;
        height: 17px;
    }

    body.dark-mode .sc-top-right {
        gap: 5px;
    }

    body.dark-mode .sc-search {
        max-width: none;
    }

    body.dark-mode .sc-search input {
        font-size: 11px;
    }

    body.dark-mode .sc-stat {
        width: 100%;
    }

    body.dark-mode .sc-card-header {
        padding-left: 10px;
        padding-right: 10px;
    }

}



/* Very small phones */
@media (max-width: 360px) {

    body.dark-mode .sc-search {
        display: none;
    }

    body.dark-mode .sc-topbar {
        justify-content: flex-end;
    }

    body.dark-mode .sc-top-right {
        margin-left: auto;
    }

}


/* ---------------------------------------------------------
   SMOOTH TRANSITION
   --------------------------------------------------------- */

body,
.sc-app,
.sc-sidebar,
.sc-main,
.sc-content,
.sc-topbar,
.sc-search,
.sc-welcome,
.sc-stat,
.sc-card,
.sc-calendar-card,
.sc-promo,
.sc-revenue-card,
.sc-action {
    transition:
        background-color .25s ease,
        color .25s ease,
        border-color .25s ease,
        box-shadow .25s ease;
}
/* =========================================================
   APPOINTMENTS OVERVIEW — DARK MODE ONLY
   ========================================================= */

body.dark-mode .sc-appointments-card {
    background: #10283b !important;
    border: 1px solid #29465b !important;
}

/* Header */
body.dark-mode .sc-appointments-card .sc-card-header {
    background: #10283b !important;
    border-bottom: 1px solid #29465b !important;
}

body.dark-mode .sc-appointments-card .sc-card-title {
    color: #f1f7fa !important;
}

body.dark-mode .sc-appointments-card .sc-card-title svg {
    color: #c5d8e3 !important;
}

/* 7 Days / 30 Days / 3 Months / 1 Year */
body.dark-mode .sc-appointments-card .sc-period {
    color: #8da5b5 !important;
    background: transparent !important;
}

body.dark-mode .sc-appointments-card .sc-period:hover {
    color: #dceaf2 !important;
    background: #19384d !important;
}

body.dark-mode .sc-appointments-card .sc-period.active {
    background: #dceeff !important;
    color: #1878c9 !important;
}

/* Chart area */
body.dark-mode .sc-appointments-card .sc-chart-body {
    background: #10283b !important;
}

/* Completed / Scheduled legend */
body.dark-mode .sc-appointments-card .sc-chart-legend {
    color: #9bb0bd !important;
}

body.dark-mode .sc-appointments-card .sc-legend-item {
    color: #9bb0bd !important;
}

body.dark-mode .sc-appointments-card .sc-dot-blue {
    background: #3c94e8 !important;
}

body.dark-mode .sc-appointments-card .sc-dot-green {
    background: #22b991 !important;
}

/* SVG chart */
body.dark-mode .sc-appointments-card .sc-chart-svg {
    background: transparent !important;
}

/* Grid lines */
body.dark-mode .sc-appointments-card .sc-chart-svg g[stroke="#edf2f6"] {
    stroke: #29465b !important;
}

/* All chart text */
body.dark-mode .sc-appointments-card .sc-chart-svg text {
    fill: #8da5b5 !important;
}

/* Vertical grid lines */
body.dark-mode .sc-appointments-card .sc-chart-svg line {
    stroke: #29465b !important;
}

/* Completed line */
body.dark-mode .sc-appointments-card .sc-chart-svg path[stroke="#2388e8"] {
    stroke: #3d9cf0 !important;
}

/* Scheduled line */
body.dark-mode .sc-appointments-card .sc-chart-svg path[stroke="#20b486"] {
    stroke: #25c49a !important;
}

/* Blue chart points */
body.dark-mode .sc-appointments-card .sc-chart-svg circle[fill="#2388e8"] {
    fill: #3d9cf0 !important;
    stroke: #10283b !important;
}

/* Green chart points */
body.dark-mode .sc-appointments-card .sc-chart-svg circle[fill="#20b486"] {
    fill: #25c49a !important;
    stroke: #10283b !important;
}

/* Chart filled areas */
body.dark-mode .sc-appointments-card .sc-chart-svg path[fill="#2388e8"] {
    fill: #2388e8 !important;
    opacity: .12 !important;
}

body.dark-mode .sc-appointments-card .sc-chart-svg path[fill="#20b486"] {
    fill: #20b486 !important;
    opacity: .10 !important;
}


/* ---------------------------------------------------------
   RESPONSIVE
   --------------------------------------------------------- */

@media (max-width: 850px) {

    body.dark-mode .sc-appointments-card {
        background: #10283b !important;
    }

    body.dark-mode .sc-appointments-card .sc-chart-body {
        overflow-x: auto;
    }

    body.dark-mode .sc-appointments-card .sc-chart-svg {
        min-width: 600px;
    }
}

@media (max-width: 650px) {

    body.dark-mode .sc-appointments-card .sc-card-header {
        flex-wrap: wrap;
        gap: 10px;
    }

    body.dark-mode .sc-appointments-card .sc-periods {
        width: 100%;
        justify-content: flex-start;
        overflow-x: auto;
        scrollbar-width: none;
    }

    body.dark-mode .sc-appointments-card .sc-periods::-webkit-scrollbar {
        display: none;
    }

    body.dark-mode .sc-appointments-card .sc-period {
        flex-shrink: 0;
    }

    body.dark-mode .sc-appointments-card .sc-chart-body {
        padding-bottom: 12px;
    }
}
/* =========================================================
   MOBILE RESPONSIVE
   RECENT PATIENTS + QUICK ACTIONS
   ========================================================= */


/* =========================================================
   RECENT PATIENTS
   ========================================================= */

@media (max-width: 650px) {

    .sc-patients-card {
        width: 100% !important;
        min-width: 0 !important;
        overflow: hidden !important;
    }

    .sc-patients-card .sc-card-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 10px !important;
        padding: 14px 14px !important;
    }

    .sc-patients-card .sc-card-title {
        font-size: 13px !important;
        white-space: nowrap !important;
    }

    .sc-patients-card .sc-view-all {
        font-size: 10px !important;
        white-space: nowrap !important;
    }

    /*
       Table becomes horizontally scrollable
       instead of breaking the dashboard.
    */
    .sc-patients-card .sc-table-wrap {
        width: 100% !important;
        overflow-x: auto !important;
        overflow-y: hidden !important;
        -webkit-overflow-scrolling: touch !important;
        scrollbar-width: thin !important;
    }

    .sc-patients-card .sc-table {
        min-width: 560px !important;
        width: 100% !important;
        white-space: nowrap !important;
    }

    .sc-patients-card .sc-table th,
    .sc-patients-card .sc-table td {
        padding: 9px 8px !important;
        font-size: 10px !important;
    }

    .sc-patients-card .sc-table th:first-child,
    .sc-patients-card .sc-table td:first-child {
        width: 30px !important;
        padding-left: 12px !important;
    }

    .sc-patients-card .sc-table th:nth-child(2),
    .sc-patients-card .sc-table td:nth-child(2) {
        min-width: 145px !important;
    }

    .sc-patients-card .sc-table th:nth-child(3),
    .sc-patients-card .sc-table td:nth-child(3) {
        min-width: 125px !important;
    }

    .sc-patients-card .sc-table th:nth-child(4),
    .sc-patients-card .sc-table td:nth-child(4) {
        min-width: 100px !important;
    }

    .sc-patients-card .sc-table th:nth-child(5),
    .sc-patients-card .sc-table td:nth-child(5) {
        min-width: 75px !important;
    }

    .sc-patients-card .sc-mini-avatar {
        width: 24px !important;
        height: 24px !important;
        min-width: 24px !important;
        font-size: 8px !important;
    }

}


/* =========================================================
   VERY SMALL PHONES
   ========================================================= */

@media (max-width: 430px) {

    .sc-patients-card .sc-card-header {
        padding: 12px !important;
    }

    .sc-patients-card .sc-card-title {
        font-size: 12px !important;
    }

    .sc-patients-card .sc-table {
        min-width: 540px !important;
    }

    .sc-patients-card .sc-table th,
    .sc-patients-card .sc-table td {
        padding: 8px 7px !important;
        font-size: 9px !important;
    }

}


/* =========================================================
   QUICK ACTIONS
   ========================================================= */

@media (max-width: 650px) {

    .sc-actions-card {
        width: 100% !important;
        min-width: 0 !important;
    }

    .sc-actions-card .sc-card-header {
        padding: 14px !important;
    }

    .sc-actions-card .sc-card-title {
        font-size: 13px !important;
    }

    /*
       Keep two action buttons per row
       just like the desktop reference.
    */
    .sc-actions {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 8px !important;
        padding: 10px !important;
    }

    .sc-actions .sc-action {
        width: 100% !important;
        min-width: 0 !important;
        min-height: 52px !important;

        display: flex !important;
        align-items: center !important;

        padding: 8px !important;
        gap: 8px !important;

        box-sizing: border-box !important;
    }

    .sc-actions .sc-action-icon {
        width: 30px !important;
        height: 30px !important;
        min-width: 30px !important;

        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .sc-actions .sc-action-icon svg {
        width: 15px !important;
        height: 15px !important;
    }

    .sc-actions .sc-action-text {
        font-size: 9px !important;
        line-height: 1.2 !important;
        white-space: normal !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }

}


/* =========================================================
   SMALL PHONES
   ========================================================= */

@media (max-width: 430px) {

    .sc-actions {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 7px !important;
        padding: 9px !important;
    }

    .sc-actions .sc-action {
        min-height: 50px !important;
        padding: 7px !important;
        gap: 6px !important;
    }

    .sc-actions .sc-action-icon {
        width: 27px !important;
        height: 27px !important;
        min-width: 27px !important;
    }

    .sc-actions .sc-action-icon svg {
        width: 13px !important;
        height: 13px !important;
    }

    .sc-actions .sc-action-text {
        font-size: 8px !important;
    }

}


/* =========================================================
   EXTRA SMALL PHONES
   ========================================================= */

@media (max-width: 360px) {

    .sc-actions {
        gap: 6px !important;
        padding: 8px !important;
    }

    .sc-actions .sc-action {
        min-height: 48px !important;
        padding: 6px !important;
    }

    .sc-actions .sc-action-icon {
        width: 25px !important;
        height: 25px !important;
        min-width: 25px !important;
    }

    .sc-actions .sc-action-text {
        font-size: 7.5px !important;
    }

}
/* =========================================================
   FUNCTIONAL CALENDAR
   ========================================================= */

.sc-calendar-dates span[role="button"] {
    cursor: pointer;
    transition: all 0.18s ease;
}

.sc-calendar-dates span[role="button"]:hover {
    background: #eaf4fc;
    color: #1978c8;
    border-radius: 50%;
}

.sc-calendar-dates span[role="button"]:focus {
    outline: none;
}

.sc-calendar-dates span.selected-date {
    background: #dff0ff;
    color: #1675c1;
    border-radius: 50%;
}

.sc-calendar-dates span.today.selected-date {
    background: #1978c8;
    color: #ffffff;
    border-radius: 50%;
}

body.dark-mode .sc-calendar-dates span[role="button"]:hover {
    background: #193d55;
    color: #73c5ff;
}

body.dark-mode .sc-calendar-dates span.selected-date {
    background: #214f6e;
    color: #8bd1ff;
}

body.dark-mode .sc-calendar-dates span.today.selected-date {
    background: #1978c8;
    color: #ffffff;
}

.sc-calendar-dates span[role="button"]:focus-visible {
    box-shadow: 0 0 0 2px rgba(25, 120, 200, 0.25);
}


/* =========================================================
   MOBILE CALENDAR
   ========================================================= */

@media (max-width: 650px) {

    .sc-calendar {
        width: 100%;
    }

    .sc-calendar-days,
    .sc-calendar-dates {
        width: 100%;
    }

    .sc-calendar-days span,
    .sc-calendar-dates span {
        min-width: 0;
    }

    .sc-calendar-header {
        width: 100%;
    }

}


@media (max-width: 430px) {

    .sc-calendar-month {
        font-size: 15px;
    }

    .sc-calendar-arrow {
        width: 32px;
        height: 32px;
    }

    .sc-calendar-days span,
    .sc-calendar-dates span {
        font-size: 12px;
    }

}


@media (max-width: 360px) {

    .sc-calendar-month {
        font-size: 14px;
    }

    .sc-calendar-arrow {
        width: 29px;
        height: 29px;
    }

    .sc-calendar-days span,
    .sc-calendar-dates span {
        font-size: 11px;
    }

}

/* Header profile dropdown */
.sc-profile-menu-wrap { position: relative; }
.sc-doctor {
    padding: 0; border: 0; background: transparent; color: inherit; font: inherit; text-align: left;
    cursor: pointer;
}
.sc-doctor-info { display: block; }
.sc-doctor-name, .sc-doctor-role { display: block; }
.sc-doctor:focus-visible, .sc-profile-dropdown a:focus-visible, .sc-profile-dropdown button:focus-visible {
    outline: 2px solid #2385df; outline-offset: 3px; border-radius: 5px;
}
.sc-profile-dropdown {
    position: absolute; z-index: 120; top: calc(100% + 9px); right: 0; min-width: 180px;
    padding: 6px; border: 1px solid #e4ebf2; border-radius: 9px; background: #fff;
    box-shadow: 0 12px 30px rgba(20, 44, 68, .18);
}
.sc-profile-dropdown[hidden] { display: none; }
.sc-profile-dropdown a, .sc-profile-dropdown button {
    display: block; width: 100%; padding: 10px 11px; border: 0; border-radius: 6px;
    background: transparent; color: #18344e; font: inherit; font-size: 12px; text-align: left;
    text-decoration: none; cursor: pointer;
}
.sc-profile-dropdown a:hover, .sc-profile-dropdown button:hover,
.sc-profile-dropdown a:focus-visible, .sc-profile-dropdown button:focus-visible {
    background: #f1f6fa;
}
.sc-profile-dropdown form { margin: 0; border-top: 1px solid #e8eef4; padding-top: 5px; }
.sc-profile-dropdown form button { color: #b42332; }
.sc-profile-menu-wrap [data-profile-toggle][aria-expanded="true"] .sc-chevron { transform: rotate(180deg); }
body.dark-mode .sc-profile-dropdown { border-color: #344a60; background: #12263a; box-shadow: 0 12px 30px rgba(0, 0, 0, .4); }
body.dark-mode .sc-profile-dropdown a, body.dark-mode .sc-profile-dropdown button { color: #e4edf6; }
body.dark-mode .sc-profile-dropdown a:hover, body.dark-mode .sc-profile-dropdown button:hover,
body.dark-mode .sc-profile-dropdown a:focus-visible, body.dark-mode .sc-profile-dropdown button:focus-visible { background: #20374d; }
body.dark-mode .sc-profile-dropdown form { border-color: #344a60; }
body.dark-mode .sc-profile-dropdown form button { color: #ff9ea8; }
@media (max-width: 700px) {
    .sc-profile-menu-wrap .sc-doctor-info, .sc-profile-menu-wrap .sc-chevron { display: none; }
}

/* Global patient and appointment search */
.sc-search { position: relative; }
.sc-search-results {
    position: absolute; z-index: 140; inset-block-start: calc(100% + 8px); inset-inline-start: 0;
    width: min(390px, calc(100vw - 24px)); max-height: min(430px, calc(100vh - 100px)); overflow-y: auto;
    border: 1px solid #dce6ef; border-radius: 9px; background: #fff; color: #193554;
    box-shadow: 0 12px 32px #112b4626; text-align: start;
}
.sc-search-results[hidden] { display: none; }
.sc-search-result { display: grid; gap: 3px; padding: 10px 12px; border-bottom: 1px solid #edf1f5; text-decoration: none; }
.sc-search-result:last-child { border-bottom: 0; }
.sc-search-result:hover, .sc-search-result:focus-visible { background: #f1f7fc; outline: 0; }
.sc-search-kind, .sc-search-detail { color: #71839b; font-size: 10px; }
.sc-search-result strong { color: #193554; font-size: 12px; }
.sc-search-message { padding: 12px; color: #71839b; font-size: 11px; }
.sc-search-status { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; }
body.dark-mode .sc-search-results { border-color: #344a60; background: #12263a; color: #e4edf6; }
body.dark-mode .sc-search-result { border-color: #344a60; }
body.dark-mode .sc-search-result:hover, body.dark-mode .sc-search-result:focus-visible { background: #20374d; }
body.dark-mode .sc-search-result strong { color: #e4edf6; }
body.dark-mode .sc-search-kind, body.dark-mode .sc-search-detail, body.dark-mode .sc-search-message { color: #aebdcb; }

/* Shared shell direction and dashboard RTL adjustments */
html[dir="rtl"] .sc-sidebar { left: auto; right: 0; }
html[dir="rtl"] .sc-main { margin-left: 0; margin-right: var(--sidebar-width); }
html[dir="rtl"] .sc-nav-item { text-align: right; }
html[dir="rtl"] .sc-search input { direction: rtl; text-align: right; }
html[dir="rtl"] .sc-reminder-panel { right: auto; left: -8px; }
html[dir="rtl"] .sc-profile-dropdown { right: auto; left: 0; }
html[dir="rtl"] .sc-doctor { text-align: right; }
html[dir="rtl"] table th, html[dir="rtl"] table td { text-align: right; }
html[dir="rtl"] .sc-promo-content { width: 58%; padding: 32px 18px 20px 0; text-align: right; }
html[dir="rtl"] .sc-promo-title { font-size: 22px; line-height: 1.45; letter-spacing: 0; overflow-wrap: anywhere; }
html[dir="rtl"] .sc-promo-text { font-size: 12px; line-height: 1.8; }
html[dir="rtl"] .sc-promo-doctor { right: auto; left: 0; width: 45%; }
html[dir="rtl"] .sc-promo-image { object-position: 45% center; }
html[dir="rtl"] .sc-promo-button svg { transform: scaleX(-1); }
html[dir="rtl"] .sc-card-header, html[dir="rtl"] .sc-chart-legend { direction: rtl; }

@media (max-width: 850px) {
    html[dir="rtl"] .sc-sidebar { left: auto; right: 0; transform: translateX(100%); }
    html[dir="rtl"] .sc-sidebar.open { transform: translateX(0); }
    html[dir="rtl"] .sc-main { margin-right: 0; }
    html[dir="rtl"] .sc-search-results { inset-inline-start: auto; inset-inline-end: 0; }
}
@media (max-width: 480px) {
    html[dir="rtl"] .sc-promo-content { width: 65%; padding: 24px 14px 18px 0; }
    html[dir="rtl"] .sc-promo-title { font-size: 18px; }
    html[dir="rtl"] .sc-promo-text { font-size: 10px; }
    html[dir="rtl"] .sc-promo-doctor { width: 40%; }
}

/* Shared dashboard theme for the feature modules with their own component styles. */
body.dark-mode .patients-page,body.dark-mode .ap,body.dark-mode .dc,body.dark-mode .rx-page,body.dark-mode .billing-page,body.dark-mode .payments-page{color:#e3edf8}
body.dark-mode .patients-page h1,body.dark-mode .patients-page h2,body.dark-mode .patients-page h3,body.dark-mode .ap h1,body.dark-mode .ap h2,body.dark-mode .ap h3,body.dark-mode .dc h1,body.dark-mode .dc h2,body.dark-mode .dc h3,body.dark-mode .rx-page h1,body.dark-mode .rx-page h2,body.dark-mode .billing-page h1,body.dark-mode .billing-page h2,body.dark-mode .billing-page h3,body.dark-mode .payments-page h1,body.dark-mode .payments-page h2,body.dark-mode .payments-page h3{color:#edf5ff}
body.dark-mode .patients-page :is(.pt-card,.pt-filter,.pt-panels,.pt-side-card,.pt-modal-card,.pt-menu-pop),body.dark-mode .ap :is(.ap-card,.ap-filter,.ap-table-card,.ap-modal-card,.ap-range-popover,.ap-stat),body.dark-mode .dc :is(.dc-card,.dc-modal-card,.dc-stat),body.dark-mode .rx-page :is(.rx-card,.rx-patient-suggestions),body.dark-mode .billing-page :is(.billing-card,.billing-rail-card,.billing-side-card,.billing-modal,.billing-stat),body.dark-mode .payments-page :is(.pay-panel,.pay-side-card,.payment-modal,.pay-stat){border-color:#293e56;background:#182a40;color:#e3edf8;box-shadow:none}
body.dark-mode .patients-page :is(.pt-heading p,.pt-stat-copy small,.pt-field label,.pt-side-head,.pt-person small,.pt-recent,.pt-empty,.pt-footer),body.dark-mode .ap :is(.ap-head p,.ap-field label,.ap-sub,.ap-empty,.ap-footer,.ap-calendar-head,.ap-card-head),body.dark-mode .dc :is(.dc-heading p,.dc-meta,.dc-empty,.dc-legend,.dc-bottom-head p,.dc-detail-line),body.dark-mode .rx-page :is(.rx-head p,.rx-field label,.rx-result-summary,.rx-treatment-state,.rx-patient-status),body.dark-mode .billing-page :is(.billing-heading p,.billing-stat-label,.billing-stat-foot,.billing-filter-field label,.billing-table-footer,.billing-activity-copy span),body.dark-mode .payments-page :is(.pay-heading p,.pay-panel p,.pay-stat-label,.pay-side small){color:#a9bbd0}
body.dark-mode .patients-page :is(input,select,textarea),body.dark-mode .ap :is(.ap-control,.ap-form input,.ap-form select,.ap-form textarea,.ap-patient-search),body.dark-mode .dc :is(.dc-form input,.dc-form select,.dc-form textarea,.dc-controls select),body.dark-mode .rx-page :is(input,select,textarea),body.dark-mode .billing-page :is(.billing-field,.billing-select,.billing-form input,.billing-form select,.billing-form textarea),body.dark-mode .payments-page :is(input,select,textarea){border-color:#324861;background:#13253a;color:#e3edf8}
body.dark-mode .patients-page :is(input,select,textarea)::placeholder,body.dark-mode .ap :is(input,textarea)::placeholder,body.dark-mode .dc :is(input,textarea)::placeholder,body.dark-mode .rx-page :is(input,textarea)::placeholder,body.dark-mode .billing-page :is(input,textarea)::placeholder,body.dark-mode .payments-page :is(input,textarea)::placeholder{color:#8298b2}
body.dark-mode .patients-page :is(.pt-table th,.pt-table thead),body.dark-mode .ap .ap-table th,body.dark-mode .rx-page .rx-table th,body.dark-mode .billing-page .billing-table th,body.dark-mode .payments-page .payment-table th{background:#20344c;color:#d4e1ef}
body.dark-mode .patients-page :is(.pt-table td,.pt-footer,.pt-recent-item),body.dark-mode .ap :is(.ap-table td,.ap-footer,.ap-schedule-row,.ap-day),body.dark-mode .dc :is(.dc-table td,.dc-list-row,.dc-appointments),body.dark-mode .rx-page :is(.rx-table td,.rx-treatment-list),body.dark-mode .billing-page :is(.billing-table td,.billing-table-footer,.billing-activity-item,.billing-summary-row),body.dark-mode .payments-page :is(.payment-table td,.payment-number){border-color:#2b4058;color:#c5d5e7}
body.dark-mode .patients-page :is(.pt-table tbody tr:hover,.pt-action:hover,.pt-pagination a),body.dark-mode .ap :is(.ap-table tbody tr:hover,.ap-btn:not(.primary):hover,.ap-day:hover),body.dark-mode .dc :is(.dc-list-row:hover,.dc-button:not(.primary):hover),body.dark-mode .rx-page :is(.rx-btn:not(.primary):hover,.rx-treatment-list label:hover),body.dark-mode .billing-page :is(.billing-table tbody tr:hover,.billing-btn:not(.primary):hover),body.dark-mode .payments-page :is(.payment-table tbody tr:hover,.pay-btn-light:hover){background:#20344c;color:#edf5ff}
body.dark-mode .patients-page :is(.pt-action,.pt-icon-btn,.pt-pagination a),body.dark-mode .ap :is(.ap-icon-btn,.ap-month-nav,.ap-pages a,.ap-pages span),body.dark-mode .dc :is(.dc-button,.dc-close,.dc-tabs button),body.dark-mode .rx-page .rx-btn:not(.primary),body.dark-mode .billing-page :is(.billing-action,.billing-modal-close,.billing-btn:not(.primary)),body.dark-mode .payments-page :is(.pay-btn-light,.payment-modal button:not(.pay-btn-primary)){border-color:#324861;background:#243a54;color:#d4e1ef}
body.dark-mode .patients-page :is(.pt-errors,.pt-notice),body.dark-mode .ap .ap-warning,body.dark-mode .rx-page .rx-error{background:#2c2026;color:#ffadb5;border-color:#60363d}
body.dark-mode .ap .ap-success,body.dark-mode .dc .dc-toast{background:#193629;color:#94e2b8;border-color:#27573f}
body.dark-mode .dc .dc-arch-scroll,body.dark-mode .dc .dc-arch-label,body.dark-mode .dc .dc-tooth-summary{color:#d4e1ef}
body.dark-mode .billing-page .billing-donut:before,body.dark-mode .billing-page .billing-donut-center{background:#182a40}
body.dark-mode .patients-page :is(.pt-modal,.pt-menu-pop),body.dark-mode .ap .ap-modal,body.dark-mode .dc .dc-modal,body.dark-mode .billing-page .billing-modal,body.dark-mode .payments-page .payment-modal{color:#e3edf8}

/* Billing contrast corrections for components with their own hard-coded light-mode colors. */
body.dark-mode .billing-page .billing-heading h1,body.dark-mode .billing-page .billing-card-head h2,body.dark-mode .billing-page .billing-side-card h3{color:#edf5ff}
body.dark-mode .billing-page .billing-heading p,body.dark-mode .billing-page .billing-card-head p,body.dark-mode .billing-page .billing-stat-foot,body.dark-mode .billing-page .billing-legend-row,body.dark-mode .billing-page .billing-donut-center span,body.dark-mode .billing-page .billing-summary-row{color:#a9bbd0}
body.dark-mode .billing-page .billing-stat-value,body.dark-mode .billing-page .billing-donut-center strong,body.dark-mode .billing-page .billing-summary-row strong{color:#edf5ff}
body.dark-mode .billing-page .billing-stat-label,body.dark-mode .billing-page .billing-stat.blue .billing-stat-label,body.dark-mode .billing-page .billing-stat.orange .billing-stat-label,body.dark-mode .billing-page .billing-stat.red .billing-stat-label{color:#d4e1ef}
body.dark-mode .billing-page .billing-filters{border-color:#293e56;background:#182a40;box-shadow:none}
body.dark-mode .billing-page .billing-filter-field label{color:#a9bbd0}
body.dark-mode .billing-page .billing-field,body.dark-mode .billing-page .billing-select{border-color:#324861;background-color:#13253a;color:#e3edf8;color-scheme:dark}
body.dark-mode .billing-page .billing-field::placeholder{color:#8298b2}
body.dark-mode .billing-page .billing-field:focus{border-color:#4b91e2;box-shadow:0 0 0 3px #3689f333}
body.dark-mode .billing-page .billing-select{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23c5d5e7' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 9px center}
body.dark-mode .billing-page select option{background:#13253a;color:#e3edf8}
body.dark-mode .billing-page .billing-icon-field svg{color:#a9bbd0}
html[dir="rtl"] body.dark-mode .billing-page .billing-select{background-position:left 9px center}
body.dark-mode .billing-page .billing-btn.soft,body.dark-mode .billing-page .billing-action{border-color:#324861;background:#243a54;color:#d4e1ef}
body.dark-mode .billing-page .billing-btn.soft:hover,body.dark-mode .billing-page .billing-action:hover{background:#2b4562;color:#f1f6fb}
body.dark-mode .billing-page .billing-table th{background:#20344c;color:#d4e1ef}
body.dark-mode .billing-page .billing-table td{border-color:#2b4058;color:#c5d5e7}
body.dark-mode .billing-page .billing-table tbody tr:hover{background:#20344c}
body.dark-mode .billing-page .billing-table-footer,body.dark-mode .billing-page .billing-empty{color:#a9bbd0}
body.dark-mode .billing-page .billing-empty{color:#a9bbd0!important}
body.dark-mode .billing-page .billing-phone{color:#a9bbd0}
body.dark-mode .billing-page .billing-card-title svg{color:#75b6ff}
body.dark-mode .billing-page .billing-pagination a,body.dark-mode .billing-page .billing-pagination span{border-color:#324861;background:#243a54;color:#d4e1ef}
body.dark-mode .billing-page .billing-pagination .disabled{color:#8298b2}
body.dark-mode .billing-page .billing-pagination .current{border-color:#0866f5;background:#0866f5;color:#fff}
body.dark-mode .billing-page .billing-status.paid{background:#173b31;color:#6fe0b5}
body.dark-mode .billing-page .billing-status.partial{background:#17344f;color:#78bbff}
body.dark-mode .billing-page .billing-status.pending{background:#40331c;color:#ffd071}
body.dark-mode .billing-page .billing-status.overdue,body.dark-mode .billing-page .billing-action.delete{background:#40252c;color:#ff929c}

        /* Dashboard-only readability refinement. Keeps the existing layout and colors. */
        .sc-dashboard-grid .sc-welcome-title { font-size: 22px; }
        .sc-dashboard-grid .sc-welcome-description { font-size: 11px; }
        .sc-dashboard-grid .sc-date-line { font-size: 10px; }
        .sc-dashboard-grid .sc-financial-label { font-size: 11px; }
        .sc-dashboard-grid .sc-financial-value { font-size: clamp(16px, 1.5vw, 20px); }
        .sc-dashboard-grid .sc-financial-comparison { font-size: 9px; }
        .sc-dashboard-grid .sc-financial-support { font-size: 9px; }
        .sc-dashboard-grid .sc-stat-label { font-size: 11px; }
        .sc-dashboard-grid .sc-stat-value { font-size: 20px; }
        .sc-dashboard-grid .sc-stat-growth, .sc-dashboard-grid .sc-stat-period { font-size: 9px; }
        .sc-dashboard-grid .sc-card-title { font-size: 12px; }
        .sc-dashboard-grid .sc-view-all, .sc-dashboard-grid .sc-period { font-size: 9px; }
        .sc-dashboard-grid .sc-legend-item { font-size: 9px; }
        .sc-dashboard-grid .sc-chart-svg text { font-size: 8px; }
        .sc-dashboard-grid .sc-time, .sc-dashboard-grid .sc-person-name,
        .sc-dashboard-grid .sc-person-type { font-size: 9px; }
        .sc-dashboard-grid .sc-status { font-size: 8px; }
        .sc-dashboard-grid .sc-table th { font-size: 10px; }
        .sc-dashboard-grid .sc-table td { font-size: 11px; }
        .sc-dashboard-grid .sc-patient { font-size: 10.5px; }
        .sc-dashboard-grid .sc-active { font-size: 8px; }
        .sc-dashboard-grid .sc-action-text { font-size: 9px; }
        .sc-dashboard-grid .sc-calendar-month, .sc-dashboard-grid .sc-calendar-days span,
        .sc-dashboard-grid .sc-calendar-dates span { font-size: 10px; }
        .sc-dashboard-grid .sc-schedule-title { font-size: 10px; }
        .sc-dashboard-grid .sc-schedule-time, .sc-dashboard-grid .sc-schedule-name { font-size: 9px; }
        .sc-dashboard-grid .sc-promo-text { font-size: 9px; }
        .sc-dashboard-grid .sc-promo-button { font-size: 9px; }
        .sc-dashboard-grid .sc-revenue-change, .sc-dashboard-grid .sc-revenue-labels { font-size: 8px; }
        .sc-dashboard-grid .sc-empty, .sc-dashboard-grid .sc-empty-state,
        .sc-dashboard-grid .sc-empty-message { font-size: 10px; }

        @media (max-width: 600px) {
            .sc-dashboard-grid .sc-welcome-title { font-size: 19px; }
            .sc-dashboard-grid .sc-welcome-description { font-size: 10.5px; }
            .sc-dashboard-grid .sc-date-line { font-size: 9.5px; }
            .sc-dashboard-grid .sc-financial-label { font-size: 10px; }
            .sc-dashboard-grid .sc-stat-label { font-size: 10px; }
            .sc-dashboard-grid .sc-card-title { font-size: 11px; }
            .sc-dashboard-grid .sc-table th { font-size: 9.5px; }
            .sc-dashboard-grid .sc-table td, .sc-dashboard-grid .sc-patient { font-size: 10px; }
        }
    </style>
