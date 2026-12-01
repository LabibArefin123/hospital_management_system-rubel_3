<div class="modal fade user-profile-modal" id="userModal" tabindex="-1" aria-labelledby="userModalTitle" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            {{-- HEADER --}}
            <div class="user-modal-header">

                <div class="user-modal-heading">
                    <div class="user-modal-heading-icon">
                        <i class="fas fa-user"></i>
                    </div>

                    <div>
                        <h5 id="userModalTitle">User Profile</h5>
                        <p>View user account information</p>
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
                            data-default-image="{{ asset('uploads/images/default.jpg') }}" alt="User Profile"
                            id="userModalImage" class="user-modal-image">
                    </div>

                    <div class="user-modal-profile-info">
                        <h3 id="userModalName">User Name</h3>

                        <span class="user-modal-role">
                            <i class="fas fa-user-circle"></i>
                            Registered User
                        </span>

                        <p id="userModalUsername">@username</p>
                    </div>

                </div>


                {{-- CONTACT INFORMATION --}}
                <div class="user-modal-section">

                    <div class="user-modal-section-heading">
                        <i class="fas fa-address-card"></i>
                        <h6>Contact Information</h6>
                    </div>

                    <div class="user-modal-info-grid">

                        {{-- EMAIL --}}
                        <div class="user-modal-info-item">
                            <div class="user-modal-info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>

                            <div class="user-modal-info-content">
                                <span>Email Address</span>
                                <strong id="userModalEmail">N/A</strong>
                            </div>
                        </div>


                        {{-- PHONE --}}
                        <div class="user-modal-info-item">
                            <div class="user-modal-info-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>

                            <div class="user-modal-info-content">
                                <span>Primary Phone</span>
                                <strong id="userModalPhone">N/A</strong>
                            </div>
                        </div>


                        {{-- SECONDARY PHONE --}}
                        <div class="user-modal-info-item">
                            <div class="user-modal-info-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>

                            <div class="user-modal-info-content">
                                <span>Secondary Phone</span>
                                <strong id="userModalPhone2">N/A</strong>
                            </div>
                        </div>


                        {{-- USERNAME --}}
                        <div class="user-modal-info-item">
                            <div class="user-modal-info-icon">
                                <i class="fas fa-at"></i>
                            </div>

                            <div class="user-modal-info-content">
                                <span>Username</span>
                                <strong id="userModalUsernameInfo">N/A</strong>
                            </div>
                        </div>

                    </div>

                </div>

            </div>


            {{-- FOOTER --}}
            <div class="user-modal-footer">

                <span>
                    <i class="fas fa-shield-alt"></i>
                    User Account Information
                </span>

                <button type="button" class="user-modal-done-btn" data-bs-dismiss="modal">
                    Close
                </button>

            </div>

        </div>

    </div>

</div>
