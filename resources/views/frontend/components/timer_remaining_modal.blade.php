@if (session('developer_mode') && session('developer_mode_expires_at'))
    <div id="developerTimerData"
        data-expires-at="{{ \Illuminate\Support\Carbon::parse(session('developer_mode_expires_at'))->getTimestampMs() }}"
        data-started-at="{{ session('developer_mode_started_at') ? \Illuminate\Support\Carbon::parse(session('developer_mode_started_at'))->getTimestampMs() : '' }}"
        data-disable-url="{{ route('settings.developer.disable') }}">
    </div>
@endif
