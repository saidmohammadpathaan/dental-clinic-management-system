<!doctype html>
@php
    $locale = app()->getLocale();
    $rtl = in_array($locale, ['ps', 'fa'], true);
    $patient = $prescription->patient;
    $patientName = trim(($patient?->first_name ?? '').' '.($patient?->last_name ?? ''));
    $patientAge = $patient?->date_of_birth?->age;
    $supportedTreatmentCategories = \App\Http\Controllers\TreatmentController::CATEGORIES + ['Other' => []];
    $linkedTreatmentsByCategory = $prescription->treatments->groupBy(
        fn ($treatment) => \App\Http\Controllers\TreatmentController::categoryFor($treatment->treatment_type)
    );
    $ageLabel = match ($locale) { 'ps' => 'عمر', 'fa' => 'سن', default => 'Age' };
    $clinicalRecordLabel = match ($locale) { 'ps' => 'کلینیکي ریکارډ', 'fa' => 'سوابق کلینیکی', default => 'Clinical Record' };
    $websiteLabel = match ($locale) { 'ps' => 'وېبپاڼه', 'fa' => 'وب‌سایت', default => 'Website' };
    $contact = collect(['phone', 'email', 'address', 'website'])
        ->mapWithKeys(fn ($key) => [$key => trim((string) ($clinicContact[$key] ?? ''))])
        ->filter(fn ($value) => $value !== '');
@endphp
<html lang="{{ $locale }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('prescriptions.print_title') }} #{{ $prescription->id }}</title>
    <style>
        :root{color-scheme:light;--navy:#102b50;--blue:#214c7c;--green:#a7ce42;--ink:#1c2e45;--muted:#667990;--line:#ccd6e2;--pale:#f5f8fc}
        *{box-sizing:border-box}
        html{background:#e9eef4}
        body{margin:0;padding:22px;color:var(--ink);font-family:Arial,"Noto Naskh Arabic",Tahoma,sans-serif;font-size:11pt;line-height:1.45;-webkit-print-color-adjust:exact;print-color-adjust:exact}
        .rx-paper{display:flex;flex-direction:column;width:210mm;min-height:297mm;margin:0 auto;background:#fff;box-shadow:0 10px 34px #17355520;overflow:visible}
        .rx-header-banner{display:block;width:100%;height:auto;object-fit:contain}
        .rx-header{display:block;line-height:0}
        .rx-content{display:flex;flex:1;flex-direction:column;padding:0 7mm}
        .rx-patient-row{display:flex;align-items:baseline;gap:2mm 3mm;padding:1mm 0 5mm;border-bottom:1px solid var(--line)}
        .rx-patient-field{display:flex;flex:1;align-items:baseline;gap:1.5mm;min-width:0}
        .rx-patient-field.name{flex:2}
        .rx-field-label{color:#15508b;font-size:9pt;font-weight:700}
        .rx-field-value{flex:1;min-width:6mm;padding:0 1mm 1mm;border-bottom:1px dotted #6487b3;font-weight:600;overflow-wrap:anywhere}
        .rx-record-context{display:flex;flex-wrap:wrap;gap:2mm 8mm;padding:2mm 0;color:#38546f;font-size:8.5pt}
        .rx-record-context strong{color:var(--navy)}
        .rx-diagnosis{margin-top:2mm;padding:2mm 0;border-bottom:1px dotted #8797aa}
        .rx-main{display:grid;direction:ltr;grid-template-columns:30% minmax(0,1fr);gap:3mm;margin-top:3mm;flex:1;align-items:stretch}
        .rx-clinical{display:flex;min-height:100%;flex-direction:column;padding:5mm 4mm;border:1.2px solid #3c8bb7;border-radius:14mm 14mm 0 0;break-inside:auto}
        .rx-clinical h2{margin:2mm 0 6mm;color:#58753a;font-size:14pt}
        .rx-clinical ul{display:grid;gap:3mm;margin:0;padding:0;list-style:none}
        .rx-clinical li{display:flex;align-items:flex-start;gap:2mm;padding:0 0 2mm;border-bottom:1px solid #e8edf3;overflow-wrap:anywhere;break-inside:avoid}
        .rx-category-name{color:#41652f;font-weight:600}
        .rx-linked-details{display:block;margin-top:1mm;color:var(--muted);font-size:8pt;line-height:1.35}
        .rx-check{display:inline-grid;place-items:center;flex:0 0 6mm;width:6mm;height:6mm;margin-top:.5mm;border:1px solid #537f36;border-radius:1mm;color:#fff;font-size:9pt;line-height:1}
        .rx-check.active{border-color:#07834e;background:#07834e}
        .rx-no-treatment{color:var(--muted);font-size:9pt}
        .rx-prescription{display:flex;min-width:0;flex-direction:column}
        .rx-rx-mark{margin:-1mm 0 3mm;color:#607d36;font-family:Georgia,"Times New Roman",serif;font-size:34pt;font-style:italic;font-weight:700;line-height:1}
        .rx-table-wrap{width:100%;overflow-x:auto}
        .rx-med-table{width:100%;border-collapse:collapse;table-layout:fixed;font-size:9pt}
        .rx-med-table th,.rx-med-table td{padding:2mm 1.2mm;border:1px solid #b7c6d6;text-align:start;vertical-align:top;overflow-wrap:anywhere;word-break:normal}
        .rx-med-table th{background:#f2f6fa;color:#153f70;font-size:8pt;font-weight:700}
        .rx-med-table th:nth-child(1){width:7%}.rx-med-table th:nth-child(2){width:27%}.rx-med-table th:nth-child(3){width:18%}.rx-med-table th:nth-child(4){width:20%}.rx-med-table th:nth-child(5){width:20%}.rx-med-table th:nth-child(6){width:8%}
        .rx-med-table th:first-child,.rx-med-table td:first-child{text-align:center}
        .rx-med-secondary{display:block;margin-top:1mm;color:var(--muted);font-size:8pt;line-height:1.35}
        .rx-med-table tr{break-inside:avoid}
        .rx-med-table-empty{padding:4mm!important;color:var(--muted);text-align:center!important}
        .rx-medicine-instructions{margin-top:5mm;color:#304b68}
        .rx-medicine-instructions h3{margin:0 0 2mm;color:#15508b;font-size:10pt}
        .rx-medicine-instructions ol{margin:0;padding-inline-start:6mm}
        .rx-medicine-instructions li{padding:0 0 1mm 1mm;break-inside:avoid}
        .rx-instructions{margin-top:auto;padding:4mm 3mm 2mm;border-inline-start:1mm solid var(--green);background:var(--pale);break-inside:avoid}
        .rx-instructions h3{margin:0 0 1mm;color:#15508b;font-size:10pt}
        .rx-instructions p{margin:0;white-space:pre-line;overflow-wrap:anywhere}
        .rx-footer{margin-top:auto;padding:4mm 0 0;border-top:1px dotted #94a9bf;color:#415873;font-size:8.5pt;break-inside:avoid}
        .rx-footer-title{margin:0 0 2mm;color:var(--navy);font-size:9pt;font-weight:700}
        .rx-contact{display:flex;flex-wrap:wrap;gap:1.5mm 7mm;margin:0;padding:0;list-style:none}
        .rx-contact li{overflow-wrap:anywhere}
        .rx-footer-accent{position:relative;height:5mm;margin:4mm -7mm 0;overflow:hidden;background:var(--navy)}
        .rx-footer-accent:before,.rx-footer-accent:after{position:absolute;top:0;height:100%;content:"";transform:skewX(-35deg)}
        .rx-footer-accent:before{inset-inline-end:20%;width:22mm;background:#087ad0}
        .rx-footer-accent:after{inset-inline-end:17%;width:12mm;background:var(--green)}
        .rx-screen-actions{width:210mm;margin:12px auto 0;display:flex;justify-content:flex-end;gap:8px}
        .rx-screen-actions a,.rx-screen-actions button{padding:9px 15px;border:1px solid #cbd6e3;border-radius:7px;background:#fff;color:var(--navy);font:inherit;font-size:10pt;text-decoration:none;cursor:pointer}
        .rx-screen-actions button{border-color:var(--navy);background:var(--navy);color:#fff}
        @page{size:A4 portrait;margin:0}
        @media(max-width:760px){body{padding:10px}.rx-paper,.rx-screen-actions{width:100%}.rx-paper{min-height:0}.rx-content{padding:0 18px}.rx-patient-row{flex-wrap:wrap}.rx-patient-field{flex:1 1 28%}.rx-patient-field.name{flex:1 1 55%}.rx-main{grid-template-columns:1fr}.rx-clinical{order:2;min-height:0;border-radius:10mm 10mm 0 0}.rx-prescription{order:1}.rx-table-wrap{overflow-x:auto}.rx-med-table{min-width:120mm}.rx-footer{margin-top:8mm}.rx-footer-accent{margin:4mm -18px 0}}
        @media print{html,body{width:210mm;min-width:0;background:#fff}body{padding:0;font-size:9pt}.rx-paper{width:210mm;min-height:297mm;margin:0;box-shadow:none;overflow:visible}.rx-header-banner{width:100%;height:auto;object-fit:contain}.rx-content{padding:0 6mm}.rx-patient-row{gap:1mm 2mm;padding:1mm 0 3mm}.rx-main{direction:ltr;grid-template-columns:30% minmax(0,1fr);gap:3mm;margin-top:2mm}.rx-clinical,.rx-prescription{order:initial}.rx-clinical{min-height:0;padding:3mm 2.5mm;border-radius:12mm 12mm 0 0}.rx-clinical h2{font-size:11pt;margin-bottom:4mm}.rx-clinical ul{gap:2mm}.rx-med-table{font-size:8pt}.rx-med-table th{font-size:7.5pt}.rx-med-table th,.rx-med-table td{padding:1.5mm 1mm}.rx-med-secondary{font-size:7.5pt}.rx-instructions{margin-top:auto}.rx-screen-actions{display:none}.rx-table-wrap{overflow:visible}.rx-med-table{min-width:0}.rx-medicine-instructions,.rx-instructions,.rx-footer{break-inside:avoid}.rx-clinical{break-inside:auto}.rx-footer{padding-top:2mm}.rx-footer-accent{margin-inline:-6mm;margin-top:2mm}}
    </style>
</head>
<body>
<main class="rx-paper">
    <header class="rx-header"><img class="rx-header-banner" src="{{ asset('images/smilecare-prescription-header.png') }}" alt="{{ $clinicBranding['clinic_name'] }}" fetchpriority="high"></header>

    <div class="rx-content">
        <section class="rx-patient-row" aria-label="{{ __('prescriptions.patient') }}">
            <div class="rx-patient-field name"><span class="rx-field-label">{{ __('ui.patients.first_name') }}</span><span class="rx-field-value">{{ $patientName !== '' ? $patientName : '—' }}</span></div>
            @if($patientAge !== null)<div class="rx-patient-field"><span class="rx-field-label">{{ $ageLabel }}</span><span class="rx-field-value">{{ $patientAge }}</span></div>@endif
            @if($patient?->gender)<div class="rx-patient-field"><span class="rx-field-label">{{ __('ui.patients.gender') }}</span><span class="rx-field-value">{{ __('ui.patients.'.$patient->gender) }}</span></div>@endif
            @if($patient && array_key_exists('weight', $patient->getAttributes()) && $patient->weight)<div class="rx-patient-field"><span class="rx-field-label">Wt:</span><span class="rx-field-value">{{ $patient->weight }}</span></div>@endif
            <div class="rx-patient-field"><span class="rx-field-label">{{ __('prescriptions.date') }}</span><span class="rx-field-value">{{ $prescription->prescription_date?->locale($locale)->translatedFormat('M d, Y') ?? '—' }}</span></div>
        </section>
        <div class="rx-record-context">
            <span><strong>{{ __('prescriptions.doctor') }}:</strong> {{ $prescription->doctor?->name ?? __('prescriptions.no_doctor') }}@if($prescription->doctor?->role) · {{ $prescription->doctor->role }}@endif</span>
            @if($prescription->appointment)<span><strong>{{ __('prescriptions.appointment') }}:</strong> {{ $prescription->appointment->appointment_date?->locale($locale)->translatedFormat('M d, Y') ?? '—' }} {{ $prescription->appointment->appointment_time }}</span>@endif
        </div>
        @if($prescription->diagnosis)<div class="rx-diagnosis"><strong>{{ __('prescriptions.diagnosis') }}:</strong> {{ $prescription->diagnosis }}</div>@endif

        <div class="rx-main">
            <aside class="rx-clinical" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
                <h2>{{ $clinicalRecordLabel }}</h2>
                <ul>@foreach($supportedTreatmentCategories as $category => $keywords)
                    @php($linkedCategoryTreatments = $linkedTreatmentsByCategory->get($category, collect()))
                    <li>
                        <span class="rx-check {{ $linkedCategoryTreatments->isNotEmpty() ? 'active' : '' }}" aria-label="{{ $linkedCategoryTreatments->isNotEmpty() ? 'linked' : 'not linked' }}">@if($linkedCategoryTreatments->isNotEmpty())&#10003;@endif</span>
                        <span><span class="rx-category-name">{{ __('remaining.treatments_ui.categories.'.strtolower($category)) }}</span>
                            @foreach($linkedCategoryTreatments as $treatment)
                                <small class="rx-linked-details">{{ $treatment->treatment_type }}@if($treatment->treatment_date) · {{ $treatment->treatment_date->locale($locale)->translatedFormat('M d, Y') }}@endif</small>
                            @endforeach
                        </span>
                    </li>
                @endforeach</ul>
                @if($prescription->treatments->isEmpty())<p class="rx-no-treatment">{{ __('prescriptions.none') }}</p>@endif
                @if($prescription->instructions)
                    <div class="rx-instructions"><h3>{{ __('prescriptions.instructions') }}</h3><p>{{ $prescription->instructions }}</p></div>
                @endif
            </aside>

            <section class="rx-prescription" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
                <div class="rx-rx-mark" aria-hidden="true">&#8478;</div>
                <div class="rx-table-wrap">
                    <table class="rx-med-table">
                        <thead><tr><th>#</th><th>{{ __('prescriptions.medicine') }}</th><th>{{ __('prescriptions.strength') }}</th><th>{{ __('prescriptions.dosage') }} / {{ __('prescriptions.route') }}</th><th>{{ __('prescriptions.frequency') }} / {{ __('prescriptions.duration') }}</th><th>{{ __('prescriptions.quantity') }} / {{ __('prescriptions.refills') }}</th></tr></thead>
                        <tbody>
                        @forelse($prescription->items as $item)
                            <tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->medicine_name }}</td>
    <td>{{ $item->strength ?: '—' }}</td>
    <td>{{ $item->dosage ?: '—' }}<span class="rx-med-secondary">{{ __('prescriptions.route') }}: {{ $item->route ?: '—' }}</span></td>
    <td>{{ $item->frequency ?: '—' }}<span class="rx-med-secondary">{{ __('prescriptions.duration') }}: {{ $item->duration ?: '—' }}</span></td>
    <td>{{ $item->quantity ?? '—' }}<span class="rx-med-secondary">{{ __('prescriptions.refills') }}: {{ $item->refills ?? '—' }}</span></td>
</tr>
                        @empty
                            <tr><td colspan="6" class="rx-med-table-empty">{{ __('prescriptions.no_medicines') }}</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if($prescription->items->contains(fn ($item) => filled($item->instructions)))
                    <section class="rx-medicine-instructions"><h3>{{ __('prescriptions.medicine_instructions') }}</h3><ol>@foreach($prescription->items->filter(fn ($item) => filled($item->instructions)) as $item)<li><strong>{{ $item->medicine_name }}:</strong> {{ $item->instructions }}</li>@endforeach</ol></section>
                @endif
            </section>
        </div>

        <footer class="rx-footer">
            <p class="rx-footer-title">{{ $clinicBranding['clinic_name'] }}</p>
            <ul class="rx-contact">
                @foreach(['phone' => __('ui.patients.phone'), 'email' => __('ui.patients.email'), 'address' => __('ui.patients.address'), 'website' => $websiteLabel] as $key => $label)
                    @if($contact->has($key))<li><strong>{{ $label }}:</strong> <span dir="auto">{{ $contact[$key] }}</span></li>@endif
                @endforeach
            </ul>
            <div class="rx-footer-accent" aria-hidden="true"></div>
        </footer>
    </div>
</main>
<div class="rx-screen-actions"><a href="{{ route('prescriptions.show', $prescription) }}">{{ __('ui.common.cancel') }}</a><button type="button" onclick="window.print()">{{ __('prescriptions.print') }}</button></div>
</body>
</html>

