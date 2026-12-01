<div class="modal fade user-profile-modal" id="nonUserModal" tabindex="-1" aria-labelledby="nonUserModalTitle"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            {{-- HEADER --}}
            <div class="user-modal-header">

                <div class="user-modal-heading">
                    <div class="user-modal-heading-icon">
                        <i class="fas fa-user"></i>
                    </div>

                    <div>
                        <h5 id="nonUserModalTitle">Guest Patient Profile</h5>
                        <p>View guest patient contact information</p>
                    </div>
                </div>

                <button type="button" class="user-modal-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>

            </div>


            {{-- BODY --}}
            <div class="modal-body user-modal-body">

                {{-- PROFILE --}}
                <div class="user-modal-profile">

                    <div class="user-modal-image-wrapper">
                        <img src="{{ asset('uploads/images/default.jpg') }}"
                            data-default-image="{{ asset('uploads/images/default.jpg') }}" alt="Guest Patient"
                            id="nonUserModalImage" class="user-modal-image">
                    </div>

                    <div class="user-modal-profile-info">
                        <h3 id="nonUserModalName">Guest Patient</h3>

                        <span class="user-modal-role">
                            <i class="fas fa-user-clock"></i>
                            Guest Patient
                        </span>

                        <p>Non-registered patient</p>
                    </div>

                </div>


                {{-- CONTACT INFORMATION --}}
                <div class="user-modal-section">

                    <div class="user-modal-section-heading">
                        <i class="fas fa-address-card"></i>
                        <h6>Contact Information</h6>
                    </div>

                    <div class="user-modal-info-grid">

                        {{-- PHONE --}}
                        <div class="user-modal-info-item">

                            <div class="user-modal-info-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>

                            <div class="user-modal-info-content">
                                <span>Phone Number</span>
                                <strong id="nonUserModalPhone">N/A</strong>
                            </div>

                        </div>


                        {{-- APPOINTMENT --}}
                        <div class="user-modal-info-item">

                            <div class="user-modal-info-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>

                            <div class="user-modal-info-content">
                                <span>Appointment Number</span>
                                <strong id="nonUserModalAppointment">N/A</strong>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- FOOTER --}}
            <div class="user-modal-footer">

                <span>
                    <i class="fas fa-info-circle"></i>
                    Guest Patient Information
                </span>

                <button type="button" class="user-modal-done-btn" data-bs-dismiss="modal">
                    Close
                </button>

            </div>

        </div>

    </div>

</div>
