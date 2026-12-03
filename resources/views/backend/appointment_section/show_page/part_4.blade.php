<div class="card mb-4">
    <div class="card-header">
        <h4 class="show-section-title">
            <i class="fas fa-file-invoice-dollar"></i>
            Appointment & Payment Information
        </h4>
    </div>

    <div class="card-body">
        {{-- PAYMENT SUMMARY --}}
        <div class="appointment-payment-summary">
            <div class="appointment-payment-summary-item">
                <span class="show-label">Appointment Date</span>
                <strong class="show-value">
                    <i class="far fa-calendar-alt text-primary mr-1"></i>

                    {{ $appointment->appointment_date
                        ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y')
                        : 'N/A' }}
                </strong>
            </div>

            <div class="appointment-payment-summary-item">
                <span class="show-label">Appointment Time</span>
                <strong class="show-value">
                    <i class="far fa-clock text-info mr-1"></i>

                    {{ $appointment->appointment_time
                        ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
                        : 'N/A' }}
                </strong>
            </div>

            <div class="appointment-payment-summary-item amount-summary">
                <span class="show-label">Total Amount</span>
                <strong class="show-value"> ৳ {{ number_format($appointment->amount ?? 0, 2) }}</strong>
            </div>

        </div>

        <div class="show-divider"></div>

        {{-- PAYMENT DETAILS --}}
        <div class="appointment-payment-details">
            <div>
                <span class="show-label">Appointment Type</span>
                <strong class="show-value">
                    @if ($appointment->type === 'doctor')
                        <span class="appointment-payment-method">
                            <i class="fas fa-user-md"></i>
                            Doctor Consultation
                        </span>
                    @else
                        <span class="appointment-payment-method">
                            <i class="fas fa-notes-medical"></i>
                            Service
                        </span>
                    @endif
                </strong>
            </div>

            <div>
                <span class="show-label">Payment Method</span>
                <strong class="show-value">
                    {{ $payment?->payment_method
                        ? ucfirst($payment->payment_method)
                        : ($appointment->payment_method
                            ? ucfirst($appointment->payment_method)
                            : 'N/A') }}
                </strong>
            </div>

            <div>
                <span class="show-label">Appointment Status</span>
                @php
                    $paymentStatusClasses = [
                        'confirmed' => 'status-confirmed',
                        'completed' => 'status-completed',
                        'cancelled' => 'status-cancelled',
                        'pending' => 'status-pending',
                    ];

                    $paymentStatusClass = $paymentStatusClasses[$appointment->status] ?? 'status-pending';
                @endphp

                <span class="appointment-show-badge {{ $paymentStatusClass }}">
                    {{ ucfirst($appointment->status ?? 'Pending') }}
                </span>
            </div>

            @if ($appointment->status === 'confirmed')
                <div>
                    <span class="show-label">Transaction ID</span>
                    <strong class="show-value appointment-payment-transaction">
                        {{ $payment?->transaction_id ?? 'N/A' }}
                    </strong>
                </div>

                <div>
                    <span class="show-label">Reference ID</span>
                    <strong class="show-value appointment-payment-transaction">
                        {{ $payment?->payment_reference ?? 'N/A' }}
                    </strong>
                </div>

                <div>
                    <span class="show-label">Payment Type</span>
                    @if ($payment)
                        <strong class="show-value appointment-payment-method">
                            <i class="fas fa-mobile-alt"></i>
                            {{ ucfirst($payment->payment_method ?? 'Online Payment') }}
                        </strong>
                    @else
                        <strong class="show-value appointment-payment-cash">
                            <i class="fas fa-money-bill-wave mr-1"></i>
                            Cash Received
                        </strong>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
