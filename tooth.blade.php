<div class="dc-tooth" data-tooth="{{ $number }}" data-condition="{{ strtolower($chart->condition ?? 'healthy') }}">
    <button type="button" aria-label="{{ __('ui.common.tooth_aria', ['number' => $number]) }}" aria-pressed="false">
        <svg viewBox="0 0 44 64" aria-hidden="true"><path d="M22 5c-5-4-12-2-15 2-5 6-3 14-1 20 2 6 4 9 5 16 1 6 2 15 6 16 4 1 4-11 7-11s3 12 7 11c4-1 5-10 6-16 1-7 3-10 5-16 2-6 4-14-1-20-3-4-10-6-15-2-1 1-3 1-4 0Z"/></svg>
    </button>
    <b>{{ $number }}</b>
</div>
