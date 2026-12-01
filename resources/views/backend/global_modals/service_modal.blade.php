<div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            {{-- HEADER --}}
            <div class="service-modal-header">

                <div class="service-modal-heading">

                    <div class="service-modal-heading-icon">
                        <i class="fas fa-concierge-bell"></i>
                    </div>

                    <div class="service-modal-heading-content">
                        <h5 id="serviceModalLabel">Service Details</h5>
                        <p>Service information and instructions</p>
                    </div>

                </div>

                <button type="button" class="service-modal-close" data-bs-dismiss="modal" aria-label="Close">

                    <i class="fas fa-times"></i>
                </button>

            </div>

            <div class="modal-body">

                {{-- SERVICE PROFILE --}}
                <div class="service-profile-section">

                    <div class="service-image-wrapper">
                        <img src="{{ asset('uploads/images/default.jpg') }}"
                            data-default-image="{{ asset('uploads/images/default.jpg') }}" alt="Service"
                            class="service-profile-image" id="serviceModalImage">
                    </div>

                    <div class="service-profile-info">

                        <h4 id="serviceModalTitle">Service Title</h4>

                        <span class="service-price-label">
                            Service Price
                        </span>

                        <div class="service-price">
                            <i class="fas fa-money-bill-wave"></i>
                            <span>৳ <span id="serviceModalPrice">0.00</span></span>
                        </div>

                    </div>

                </div>

                {{-- DESCRIPTION --}}
                <div class="service-section">

                    <div class="service-section-title">
                        <i class="fas fa-align-left"></i>
                        Service Description
                    </div>

                    <div class="service-description" id="serviceModalDescription">

                        No description available.

                    </div>

                </div>

                {{-- INSTRUCTIONS --}}
                <div class="service-section">

                    <div class="service-section-title">
                        <i class="fas fa-clipboard-list"></i>
                        Instructions
                    </div>

                    <div class="service-instructions" id="serviceModalInstructions">

                        No instructions available.

                    </div>

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="modal-footer">

                <button type="button" class="btn service-modal-btn" data-bs-dismiss="modal">

                    <i class="fas fa-times"></i>
                    Close

                </button>

            </div>

        </div>
    </div>
</div>
