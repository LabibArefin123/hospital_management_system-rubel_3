<div class="card mb-4">

    <div class="card-header">
        <h4 class="show-section-title">
            <i class="fas fa-user"></i>
            Patient Information
        </h4>
    </div>

    <div class="card-body">

        <div class="appointment-patient-grid">

            <div class="appointment-patient-item">
                <div class="appointment-patient-icon">
                    <i class="fas fa-user"></i>
                </div>

                <div class="appointment-patient-content">
                    <span class="show-label">Full Name</span>
                    <strong class="show-value">
                        {{ $appointment->name ?? 'N/A' }}
                    </strong>
                </div>
            </div>

            <div class="appointment-patient-item">
                <div class="appointment-patient-icon">
                    <i class="fas fa-birthday-cake"></i>
                </div>

                <div class="appointment-patient-content">
                    <span class="show-label">Age</span>
                    <strong class="show-value">
                        {{ $appointment->age !== null ? $appointment->age . ' Years' : 'N/A' }}
                    </strong>
                </div>
            </div>

            <div class="appointment-patient-item">
                <div class="appointment-patient-icon">
                    <i class="fas fa-venus-mars"></i>
                </div>

                <div class="appointment-patient-content">
                    <span class="show-label">Gender</span>
                    <strong class="show-value">
                        {{ $appointment->gender ?? 'N/A' }}
                    </strong>
                </div>
            </div>

            <div class="appointment-patient-item">
                <div class="appointment-patient-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>

                <div class="appointment-patient-content">
                    <span class="show-label">Mobile Number</span>
                    <strong class="show-value">
                        {{ $appointment->phone ?? 'N/A' }}
                    </strong>
                </div>
            </div>

            <div class="appointment-patient-item">
                <div class="appointment-patient-icon">
                    <i class="fas fa-envelope"></i>
                </div>

                <div class="appointment-patient-content">
                    <span class="show-label">Email Address</span>
                    <strong class="show-value">
                        {{ $appointment->email ?? 'No Email' }}
                    </strong>
                </div>
            </div>

        </div>

    </div>
</div>
