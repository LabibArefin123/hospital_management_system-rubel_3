<div class="doctor-appointment-card">

    <div class="doctor-appointment-header">

        <div class="doctor-appointment-heading">

            <div class="doctor-appointment-heading-icon">
                <i class="fas fa-user-clock"></i>
            </div>

            <div>
                <span>PATIENT BOOKING DETAILS</span>
                <h3>Appointment Information</h3>
                <p>Patient details and appointment payment information.</p>
            </div>

        </div>

        <span class="doctor-appointment-count">
            {{ $appointments->count() }} Appointment(s)
        </span>

    </div>

    @forelse($appointments as $appointment)
        <div class="doctor-appointment-record">

            {{-- Appointment Header --}}
            <div class="doctor-appointment-record-top">

                <div>
                    <span class="doctor-appointment-record-label">
                        APPOINTMENT #{{ $appointment->id }}
                    </span>

                    <h4>
                        {{ $appointment->name ?? ($appointment->user?->name ?? 'N/A') }}
                    </h4>
                </div>

                <span class="doctor-appointment-status">
                    {{ ucfirst($appointment->status ?? 'Pending') }}
                </span>

            </div>

            {{-- Patient Information --}}
            <div class="doctor-patient-grid">

                <div class="doctor-patient-item">
                    <i class="fas fa-user"></i>
                    <div>
                        <small>Patient Name</small>
                        <strong>
                            {{ $appointment->name ?? ($appointment->user?->name ?? 'N/A') }}
                        </strong>
                    </div>
                </div>

                <div class="doctor-patient-item">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <small>Phone Number</small>
                        <strong>{{ $appointment->phone ?? 'N/A' }}</strong>
                    </div>
                </div>

                <div class="doctor-patient-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <small>Email Address</small>
                        <strong>
                            {{ $appointment->email ?? ($appointment->user?->email ?? 'N/A') }}
                        </strong>
                    </div>
                </div>

                <div class="doctor-patient-item">
                    <i class="fas fa-birthday-cake"></i>
                    <div>
                        <small>Patient Age</small>
                        <strong>{{ $appointment->age ?? 'N/A' }}</strong>
                    </div>
                </div>

                <div class="doctor-patient-item">
                    <i class="fas fa-venus-mars"></i>
                    <div>
                        <small>Gender</small>
                        <strong>{{ ucfirst($appointment->gender ?? 'N/A') }}</strong>
                    </div>
                </div>

                <div class="doctor-patient-item">
                    <i class="far fa-calendar-alt"></i>
                    <div>
                        <small>Appointment Date</small>
                        <strong>
                            {{ $appointment->appointment_date
                                ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y')
                                : 'N/A' }}
                        </strong>
                    </div>
                </div>

                <div class="doctor-patient-item">
                    <i class="far fa-clock"></i>
                    <div>
                        <small>Appointment Time</small>
                        <strong>
                            {{ $appointment->appointment_time
                                ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
                                : 'N/A' }}
                        </strong>
                    </div>
                </div>

                <div class="doctor-patient-item">
                    <i class="fas fa-calendar-check"></i>
                    <div>
                        <small>Appointment Type</small>
                        <strong>{{ ucfirst($appointment->type ?? 'N/A') }}</strong>
                    </div>
                </div>

            </div>

            {{-- Payment Information --}}
            <div class="doctor-payment-section">

                <div>
                    <small>Payment Method</small>
                    <strong>
                        {{ ucfirst(str_replace('_', ' ', $appointment->payment_method ?? 'N/A')) }}
                    </strong>
                </div>

                <div>
                    <small>Appointment Amount</small>
                    <strong class="doctor-payment-amount">
                        ৳ {{ number_format((float) ($appointment->amount ?? 0), 2) }}
                    </strong>
                </div>

                <div>
                    <small>Appointment Status</small>
                    <strong>
                        {{ ucfirst($appointment->status ?? 'Pending') }}
                    </strong>
                </div>

            </div>

        </div>

    @empty

        <div class="doctor-appointment-empty">

            <div class="doctor-appointment-empty-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>

            <h4>Appointment Information Not Found</h4>

            <p>
                This doctor schedule is marked as booked, but no appointment
                matches the doctor, date and time.
            </p>

        </div>
    @endforelse

</div>
