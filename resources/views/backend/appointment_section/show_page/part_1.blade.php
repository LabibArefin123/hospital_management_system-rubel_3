<div class="card appointment-overview-card mb-4">
    <div class="card-body">
        <div class="appointment-overview-main">

            <div class="appointment-overview-patient">
                <span class="appointment-overview-id">
                    APPOINTMENT #{{ $appointment->id }}
                </span>

                <h2>{{ $appointment->name ?? 'Unknown Patient' }}</h2>

                <div class="appointment-overview-badges">

                    @if ($appointment->type === 'doctor')
                        <span class="appointment-show-badge type-doctor">
                            <i class="fas fa-user-md"></i>
                            Doctor Consultation
                        </span>
                    @else
                        <span class="appointment-show-badge type-service">
                            <i class="fas fa-notes-medical"></i>
                            Service Appointment
                        </span>
                    @endif

                    @php
                        $statusClasses = [
                            'confirmed' => 'status-confirmed',
                            'completed' => 'status-completed',
                            'cancelled' => 'status-cancelled',
                            'pending' => 'status-pending',
                        ];

                        $statusClass = $statusClasses[$appointment->status] ?? 'status-pending';
                    @endphp

                    <span class="appointment-show-badge {{ $statusClass }}">
                        <i class="fas fa-circle" style="font-size: 6px;"></i>
                        {{ ucfirst($appointment->status ?? 'Pending') }}
                    </span>

                </div>
            </div>

            <div class="appointment-overview-schedule">
                <span class="appointment-overview-schedule-label">
                    <i class="far fa-calendar-alt mr-1"></i>
                    Scheduled Appointment
                </span>

                <strong class="appointment-overview-date">
                    {{ $appointment->appointment_date
                        ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y')
                        : 'N/A' }}
                </strong>

                <span class="appointment-overview-time">
                    <i class="far fa-clock mr-1"></i>
                    {{ $appointment->appointment_time
                        ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
                        : 'N/A' }}
                </span>
            </div>

        </div>
    </div>
</div>
