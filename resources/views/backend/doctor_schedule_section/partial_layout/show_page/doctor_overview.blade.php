<div class="doctor-overview-card">

    <div class="doctor-overview-top">

        <div>
            <span class="doctor-section-eyebrow">DOCTOR OVERVIEW</span>
            <h3>Schedule Summary</h3>
            <p>Doctor profile and current schedule information.</p>
        </div>

        <div>
            @if ($schedule->is_booked)
                <span class="doctor-status-badge booked">
                    <i class="fas fa-lock"></i>
                    Booked
                </span>
            @else
                <span class="doctor-status-badge available">
                    <i class="fas fa-check-circle"></i>
                    Available
                </span>
            @endif
        </div>

    </div>

    <div class="doctor-overview-content">

        {{-- Doctor Image --}}
        <div class="doctor-overview-image">
            <img src="{{ asset($schedule->doctor?->image ?: 'uploads/images/default.jpg') }}"
                alt="{{ $schedule->doctor->name ?? 'Doctor' }}"
                onerror="this.onerror=null;this.src='{{ asset('uploads/images/default.jpg') }}';">
        </div>

        {{-- Doctor Information --}}
        <div class="doctor-overview-main">

            <span class="doctor-id-label">
                DOCTOR #{{ $schedule->doctor_id }}
            </span>

            <h2>{{ $schedule->doctor->name ?? 'N/A' }}</h2>

            <span class="doctor-speciality-badge">
                <i class="fas fa-stethoscope"></i>
                {{ $schedule->doctor->speciality ?? 'No Speciality' }}
            </span>

            <p class="doctor-overview-description">
                {{ $schedule->doctor->about ?? 'No doctor description available.' }}
            </p>

            <div class="doctor-fee">
                <span>Consultation Fee</span>
                <strong>
                    ৳ {{ number_format((float) ($schedule->doctor->consultation_fee ?? 0), 2) }}
                </strong>
            </div>

        </div>

        {{-- Schedule Meta --}}
        <div class="doctor-overview-meta">

            <div class="doctor-meta-item">
                <div class="doctor-meta-icon date-icon">
                    <i class="far fa-calendar-alt"></i>
                </div>

                <div>
                    <small>Schedule Date</small>
                    <strong>
                        {{ \Carbon\Carbon::parse($schedule->date)->format('d M Y') }}
                    </strong>
                </div>
            </div>

            <div class="doctor-meta-item">
                <div class="doctor-meta-icon time-icon">
                    <i class="far fa-clock"></i>
                </div>

                <div>
                    <small>Schedule Time</small>
                    <strong>
                        {{ \Carbon\Carbon::parse($schedule->time)->format('h:i A') }}
                    </strong>
                </div>
            </div>

            <div class="doctor-meta-item">
                <div class="doctor-meta-icon email-icon">
                    <i class="far fa-envelope"></i>
                </div>

                <div>
                    <small>Doctor Email</small>
                    <strong>
                        {{ $schedule->doctor->user->email ?? ($schedule->doctor->email ?? 'N/A') }}
                    </strong>
                </div>
            </div>

            <div class="doctor-meta-item">
                <div class="doctor-meta-icon status-icon">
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
