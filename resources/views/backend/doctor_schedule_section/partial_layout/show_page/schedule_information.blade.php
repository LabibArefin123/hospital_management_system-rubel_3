<div class="doctor-schedule-information-card">

    <div class="doctor-schedule-information-header">

        <div class="doctor-schedule-information-icon">
            <i class="fas fa-clipboard-list"></i>
        </div>

        <div>
            <h3>Schedule Information</h3>
            <p>Complete information about this doctor's schedule.</p>
        </div>

    </div>

    <div class="doctor-schedule-information-body">

        <div class="doctor-schedule-info-row">
            <span><i class="fas fa-hashtag"></i> Schedule ID</span>
            <strong>#{{ $schedule->id }}</strong>
        </div>

        <div class="doctor-schedule-info-row">
            <span><i class="fas fa-user-md"></i> Doctor Name</span>
            <strong>{{ $schedule->doctor->name ?? 'N/A' }}</strong>
        </div>

        <div class="doctor-schedule-info-row">
            <span><i class="fas fa-fingerprint"></i> Doctor ID</span>
            <strong>{{ $schedule->doctor_id }}</strong>
        </div>

        <div class="doctor-schedule-info-row">
            <span><i class="fas fa-stethoscope"></i> Speciality</span>
            <strong>{{ $schedule->doctor->speciality ?? 'N/A' }}</strong>
        </div>

        <div class="doctor-schedule-info-row">
            <span><i class="far fa-calendar-alt"></i> Schedule Date</span>
            <strong>
                {{ \Carbon\Carbon::parse($schedule->date)->format('d F Y') }}
            </strong>
        </div>

        <div class="doctor-schedule-info-row">
            <span><i class="far fa-clock"></i> Schedule Time</span>
            <strong>
                {{ \Carbon\Carbon::parse($schedule->time)->format('h:i A') }}
            </strong>
        </div>

        <div class="doctor-schedule-info-row">
            <span><i class="fas fa-money-bill-wave"></i> Consultation Fee</span>
            <strong>
                ৳ {{ number_format((float) ($schedule->doctor->consultation_fee ?? 0), 2) }}
            </strong>
        </div>

        <div class="doctor-schedule-info-row">
            <span><i class="fas fa-toggle-on"></i> Availability</span>

            @if ($schedule->is_booked)
                <strong class="doctor-schedule-status booked">Booked</strong>
            @else
                <strong class="doctor-schedule-status available">Available</strong>
            @endif
        </div>

    </div>

</div>
