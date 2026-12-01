<div class="modal fade" id="doctorModal" tabindex="-1" aria-labelledby="doctorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            {{-- HEADER --}}
            <div class="doctor-modal-header">
                <div class="doctor-modal-heading">
                    <div class="doctor-modal-heading-icon">
                        <i class="fas fa-user-md"></i>
                    </div>

                    <div class="doctor-modal-heading-content">
                        <h5 id="doctorModalLabel">Doctor Details</h5>
                        <p>Doctor profile and professional information</p>
                    </div>

                </div>

                <button type="button" class="doctor-modal-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>

            </div>

            <div class="modal-body">
                {{-- PROFILE --}}
                <div class="doctor-profile-section">
                    <div class="doctor-profile-image-wrapper">
                        <img src="{{ asset('uploads/images/default.jpg') }}"
                            data-default-image="{{ asset('uploads/images/default.jpg') }}" alt="Doctor"
                            class="doctor-profile-image" id="doctorModalImage">
                    </div>

                    <div class="doctor-profile-info">

                        <h4 id="doctorModalName">Doctor Name</h4>

                        <div class="doctor-speciality">
                            <i class="fas fa-stethoscope"></i>
                            <span id="doctorModalSpeciality">Speciality</span>
                        </div>

                        <div class="doctor-email">
                            <i class="far fa-envelope me-1"></i>
                            <span id="doctorModalEmail">N/A</span>
                        </div>
                    </div>
                </div>

                {{-- STATISTICS --}}
                <div class="doctor-stat-grid">
                    <div class="doctor-stat-card">
                        <div class="doctor-stat-label">
                            <i class="fas fa-briefcase"></i>
                            Experience
                        </div>
                        <div class="doctor-stat-value">
                            <span id="doctorModalExperience">0</span>
                            <small>Years</small>
                        </div>
                    </div>

                    <div class="doctor-stat-card">
                        <div class="doctor-stat-label">
                            <i class="fas fa-users"></i>
                            Total Patients
                        </div>
                        <div class="doctor-stat-value" id="doctorModalPatients">
                            0
                        </div>
                    </div>

                    <div class="doctor-stat-card">
                        <div class="doctor-stat-label">
                            <i class="fas fa-chart-line"></i>
                            Success Rate
                        </div>
                        <div class="doctor-stat-value">
                            <span id="doctorModalSuccessRate">0</span>%
                        </div>
                    </div>

                    <div class="doctor-stat-card">
                        <div class="doctor-stat-label">
                            <i class="fas fa-money-bill-wave"></i>
                            Consultation Fee
                        </div>
                        <div class="doctor-stat-value">
                            <span id="doctorModalFee">0</span>
                        </div>
                    </div>

                </div>

                {{-- PROFESSIONAL DETAILS --}}
                <div class="doctor-details-section">
                    <div class="doctor-section-title">
                        <i class="fas fa-id-card"></i>
                        Professional Information
                    </div>

                    <div class="doctor-details-grid">

                        <div class="doctor-detail-item">
                            <span class="doctor-detail-label">Qualification</span>
                            <div class="doctor-detail-value" id="doctorModalQualification">
                                N/A
                            </div>
                        </div>

                        <div class="doctor-detail-item">
                            <span class="doctor-detail-label">Location</span>
                            <div class="doctor-detail-value" id="doctorModalLocation">
                                N/A
                            </div>
                        </div>

                        <div class="doctor-detail-item">
                            <span class="doctor-detail-label">Availability</span>
                            <div class="doctor-detail-value">
                                <span class="doctor-availability" id="doctorModalAvailability">
                                    <i class="fas fa-check-circle"></i>
                                    Available
                                </span>
                            </div>
                        </div>

                    </div>

                </div>

                {{-- ABOUT --}}
                <div class="doctor-about-section">
                    <div class="doctor-section-title">
                        <i class="fas fa-user-edit"></i>
                        About Doctor
                    </div>

                    <div class="doctor-about-content" id="doctorModalAbout">
                        No information available.
                    </div>
                </div>
            </div>

            {{-- FOOTER --}}
            <div class="modal-footer">
                <button type="button" class="btn doctor-modal-btn doctor-modal-btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i>
                    Close
                </button>
            </div>
        </div>
    </div>
</div>
