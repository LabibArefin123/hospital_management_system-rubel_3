<div class="schedule-information-card">

    <div class="schedule-information-header">
        <div class="schedule-information-icon">
            <i class="fas fa-clipboard-list"></i>
        </div>

        <div>
            <h3>Schedule Information</h3>
            <p>Complete record information for this service schedule.</p>
        </div>
    </div>

    <div class="schedule-information-body">

        <div class="schedule-info-row">
            <span><i class="fas fa-hashtag"></i> Schedule ID</span>
            <strong>#{{ $schedule->id }}</strong>
        </div>

        <div class="schedule-info-row">
            <span><i class="fas fa-concierge-bell"></i> Service Name</span>
            <strong>{{ $schedule->service->title ?? 'N/A' }}</strong>
        </div>

        <div class="schedule-info-row">
            <span><i class="fas fa-fingerprint"></i> Service ID</span>
            <strong>{{ $schedule->service_id }}</strong>
        </div>

        <div class="schedule-info-row">
            <span><i class="far fa-calendar-alt"></i> Schedule Date</span>
            <strong>{{ \Carbon\Carbon::parse($schedule->date)->format('d F Y') }}</strong>
        </div>

        <div class="schedule-info-row">
            <span><i class="far fa-clock"></i> Schedule Time</span>
            <strong>{{ \Carbon\Carbon::parse($schedule->time)->format('h:i A') }}</strong>
        </div>

        <div class="schedule-info-row">
            <span><i class="fas fa-money-bill-wave"></i> Service Price</span>
            <strong>৳ {{ number_format((float) ($schedule->service->price ?? 0), 2) }}</strong>
        </div>

        <div class="schedule-info-row">
            <span><i class="fas fa-toggle-on"></i> Availability</span>

            @if ($schedule->is_booked)
                <strong class="schedule-info-status booked">Booked</strong>
            @else
                <strong class="schedule-info-status available">Available</strong>
            @endif
        </div>

    </div>

</div>
