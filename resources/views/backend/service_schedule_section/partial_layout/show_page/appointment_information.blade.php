<div class="appointment-information-card">

    <div class="appointment-information-header">

        <div class="appointment-heading">
            <div class="appointment-heading-icon">
                <i class="fas fa-user-clock"></i>
            </div>

            <div>
                <span>BOOKING DETAILS</span>
                <h3>Appointment Information</h3>
                <p>Customer and payment information for this booked schedule.</p>
            </div>
        </div>

        <span class="appointment-count">
            {{ $appointments->count() }} Appointment(s)
        </span>

    </div>

    @forelse($appointments as $appointment)
        <div class="appointment-record">

            <div class="appointment-record-top">
                <div>
                    <span class="appointment-record-label">
                        APPOINTMENT #{{ $appointment->id }}
                    </span>
                    <h4>{{ $appointment->name ?? ($appointment->user?->name ?? 'N/A') }}</h4>
                </div>

                <span class="appointment-status-badge">
                    {{ ucfirst($appointment->status ?? 'Pending') }}
                </span>
            </div>

            <div class="appointment-customer-grid">

                <div class="appointment-detail-item">
                    <i class="fas fa-user"></i>
                    <div>
                        <small>Customer Name</small>
                        <strong>
                            {{ $appointment->name ?? ($appointment->user?->name ?? 'N/A') }}
                        </strong>
                    </div>
                </div>

                <div class="appointment-detail-item">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <small>Phone Number</small>
                        <strong>{{ $appointment->phone ?? 'N/A' }}</strong>
                    </div>
                </div>

                <div class="appointment-detail-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <small>Email Address</small>
                        <strong>{{ $appointment->email ?? ($appointment->user?->email ?? 'N/A') }}</strong>
                    </div>
                </div>

                <div class="appointment-detail-item">
                    <i class="fas fa-birthday-cake"></i>
                    <div>
                        <small>Age</small>
                        <strong>{{ $appointment->age ?? 'N/A' }}</strong>
                    </div>
                </div>

                <div class="appointment-detail-item">
                    <i class="fas fa-venus-mars"></i>
                    <div>
                        <small>Gender</small>
                        <strong>{{ ucfirst($appointment->gender ?? 'N/A') }}</strong>
                    </div>
                </div>

                <div class="appointment-detail-item">
                    <i class="fas fa-calendar"></i>
                    <div>
                        <small>Appointment Date</small>
                        <strong>
                            {{ $appointment->appointment_date
                                ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y')
                                : 'N/A' }}
                        </strong>
                    </div>
                </div>

                <div class="appointment-detail-item">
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

                <div class="appointment-detail-item">
                    <i class="fas fa-tag"></i>
                    <div>
                        <small>Appointment Type</small>
                        <strong>{{ ucfirst($appointment->type ?? 'N/A') }}</strong>
                    </div>
                </div>

            </div>

            <div class="appointment-payment-section">

                <div>
                    <small>Payment Method</small>
                    <strong>
                        {{ ucfirst(str_replace('_', ' ', $appointment->payment_method ?? 'N/A')) }}
                    </strong>
                </div>

                <div>
                    <small>Appointment Amount</small>
                    <strong class="appointment-amount">
                        ৳ {{ number_format((float) $appointment->amount, 2) }}
                    </strong>
                </div>

                <div>
                    <small>Payment Status</small>
                    <strong>
                        {{ ucfirst($appointment->status ?? 'Pending') }}
                    </strong>
                </div>

            </div>

        </div>

    @empty

        <div class="appointment-not-found">
            <div class="appointment-not-found-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>

            <h4>Appointment Information Not Found</h4>

            <p>
                This schedule is marked as booked, but no appointment matches
                its service, date and time.
            </p>

        </div>
    @endforelse

</div>
