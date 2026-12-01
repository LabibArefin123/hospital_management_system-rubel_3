<div class="service-overview-card">

    <div class="service-overview-top">
        <div>
            <span class="service-section-eyebrow">SERVICE OVERVIEW</span>
            <h3>Schedule Summary</h3>
            <p>Essential information about this scheduled service.</p>
        </div>

        <div class="service-status-wrapper">
            @if ($schedule->is_booked)
                <span class="service-status-badge booked">
                    <i class="fas fa-lock"></i>
                    Booked
                </span>
            @else
                <span class="service-status-badge available">
                    <i class="fas fa-check-circle"></i>
                    Available
                </span>
            @endif
        </div>
    </div>

    <div class="service-overview-content">

        <div class="service-overview-image">
            <img src="{{ asset($schedule->service?->image ?: 'uploads/images/default.jpg') }}"
                alt="{{ $schedule->service->title ?? 'Service Image' }}"
                onerror="this.onerror=null;this.src='{{ asset('uploads/images/default.jpg') }}';">
        </div>

        <div class="service-overview-main">

            <span class="service-id-label">
                SERVICE #{{ $schedule->service_id }}
            </span>

            <h2>{{ $schedule->service->title ?? 'N/A' }}</h2>

            <p class="service-overview-description">
                {{ $schedule->service->description ?? 'No service description available.' }}
            </p>

            <div class="service-price">
                <span>Service Price</span>
                <strong>
                    ৳ {{ number_format((float) ($schedule->service->price ?? 0), 2) }}
                </strong>
            </div>

        </div>

        <div class="service-overview-meta">

            <div class="service-meta-item">
                <div class="service-meta-icon date-icon">
                    <i class="far fa-calendar-alt"></i>
                </div>
                <div>
                    <small>Schedule Date</small>
                    <strong>
                        {{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}
                    </strong>
                </div>
            </div>

            <div class="service-meta-item">
                <div class="service-meta-icon time-icon">
                    <i class="far fa-clock"></i>
                </div>
                <div>
                    <small>Schedule Time</small>
                    <strong>
                        {{ \Carbon\Carbon::parse($schedule->time)->format('h:i A') }}
                    </strong>
                </div>
            </div>

            <div class="service-meta-item">
                <div class="service-meta-icon status-icon">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div>
                    <small>Current Status</small>
                    <strong>
                        {{ $schedule->is_booked ? 'Booked' : 'Available' }}
                    </strong>
                </div>
            </div>

        </div>

    </div>

</div>
