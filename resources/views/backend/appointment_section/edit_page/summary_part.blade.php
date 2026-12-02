<div class="col-xl-4">
    <div class="appointment-create-summary-card">
        <div class="appointment-create-summary-header">
            <h3><i class="fas fa-clipboard-list"></i> Appointment Summary</h3>
            <p>Review the updated appointment information.</p>
        </div>

        <div class="appointment-create-summary-body">
            <div class="appointment-create-summary-item">
                <span>Patient</span>
                <strong id="summaryPatient">{{ $appointment->name }}</strong>
            </div>
            <div class="appointment-create-summary-item">
                <span>Appointment Type</span>
                <strong id="summaryType">{{ ucfirst($appointment->type) }}</strong>
            </div>
            <div class="appointment-create-summary-item">
                <span>Provider</span>
                <strong id="summaryProvider">
                    {{ $appointment->doctor->name ?? ($appointment->service->title ?? 'Not selected') }}
                </strong>
            </div>
            <div class="appointment-create-summary-item">
                <span>Schedule</span>
                <strong id="summarySchedule">
                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}
                    · {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                </strong>
            </div>
            <div class="appointment-create-summary-item">
                <span>Payment Method</span>
                <strong>{{ $appointment->payment_method }}</strong>
            </div>
            <div class="appointment-create-summary-item">
                <span>Current Status</span>
                <strong>{{ ucfirst($appointment->status) }}</strong>
            </div>
            <div class="appointment-create-summary-total">
                <span>Updated Amount</span>
                <strong id="summaryAmount">৳ {{ number_format($appointment->amount, 2) }}</strong>
            </div>
        </div>
    </div>
</div>
