<div class="payment-table-card">

    {{-- TABLE HEADER --}}
    <div class="payment-table-header">

        <div class="payment-table-heading">
            <div class="payment-table-heading-icon">
                <i class="fas fa-receipt"></i>
            </div>

            <div class="payment-table-heading-content">
                <h3>Payment Transactions</h3>
                <p>Review and manage online payment records</p>
            </div>
        </div>

        <div class="payment-table-header-meta">
            <span class="payment-total-badge">
                <i class="fas fa-layer-group"></i>
                <span>{{ $payments->total() }} Payments</span>
            </span>
        </div>

    </div>


    {{-- PAYMENT TABLE --}}
    <div class="payment-table-container">

        <div class="table-responsive payment-table-responsive">

            <table class="table payment-table">

                <thead>
                    <tr>
                        <th class="payment-col-serial">#</th>
                        <th class="payment-col-patient">Patient</th>
                        <th class="payment-col-appointment">Appointment</th>
                        <th class="payment-col-provider">Doctor / Service</th>
                        <th class="payment-col-transaction">Transaction ID</th>
                        <th class="payment-col-reference">Reference</th>
                        <th class="payment-col-amount">Amount</th>
                        <th class="payment-col-method">Method</th>
                        <th class="payment-col-status">Status</th>
                        <th class="payment-col-date">Date & Time</th>
                        <th class="payment-col-action">Action</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse ($payments as $payment)
                        <tr>
                            <td class="payment-serial">
                                {{ $payments->firstItem() + $loop->index }}
                            </td>

                            {{-- PATIENT --}}
                            <td>
                                @if (!empty($payment->user_modal_data))
                                    {{-- REGISTERED USER --}}
                                    <button type="button" class="payment-patient-cell user-modal-trigger"
                                        data-bs-toggle="modal" data-bs-target="#userModal"
                                        data-name="{{ $payment->user_modal_data['name'] ?? '' }}"
                                        data-email="{{ $payment->user_modal_data['email'] ?? '' }}"
                                        data-username="{{ $payment->user_modal_data['username'] ?? '' }}"
                                        data-phone="{{ $payment->user_modal_data['phone'] ?? '' }}"
                                        data-phone2="{{ $payment->user_modal_data['phone_2'] ?? '' }}"
                                        data-image="{{ $payment->user_modal_data['image'] ?? '' }}"
                                        data-default-image="{{ asset('uploads/images/default.jpg') }}"
                                        aria-label="View registered patient profile">

                                        <img src="{{ $payment->patient_image_url }}" alt="{{ $payment->patient_name }}"
                                            class="payment-patient-image" loading="lazy">

                                        <div class="payment-patient-details">

                                            <strong>{{ $payment->patient_name }}</strong>

                                            @if ($payment->patient_phone)
                                                <small>
                                                    <i class="fas fa-phone-alt"></i>
                                                    {{ $payment->patient_phone }}
                                                </small>
                                            @else
                                                <small class="payment-muted-text">
                                                    No phone number
                                                </small>
                                            @endif

                                        </div>

                                    </button>
                                @elseif (!empty($payment->non_user_modal_data))
                                    {{-- GUEST / NON-REGISTERED USER --}}
                                    <button type="button" class="payment-patient-cell user-modal-trigger"
                                        data-bs-toggle="modal" data-bs-target="#nonUserModal"
                                        data-name="{{ $payment->non_user_modal_data['name'] ?? '' }}"
                                        data-phone="{{ $payment->non_user_modal_data['phone'] ?? '' }}"
                                        data-appointment="{{ $payment->non_user_modal_data['appointment'] ?? '' }}"
                                        data-image="{{ $payment->non_user_modal_data['image'] ?? '' }}"
                                        data-default-image="{{ asset('uploads/images/default.jpg') }}"
                                        aria-label="View guest patient profile">

                                        <img src="{{ $payment->patient_image_url }}"
                                            alt="{{ $payment->patient_name }}" class="payment-patient-image"
                                            loading="lazy">

                                        <div class="payment-patient-details">

                                            <strong>{{ $payment->patient_name }}</strong>

                                            @if ($payment->patient_phone)
                                                <small>
                                                    <i class="fas fa-phone-alt"></i>
                                                    {{ $payment->patient_phone }}
                                                </small>
                                            @else
                                                <small class="payment-muted-text">
                                                    No phone number
                                                </small>
                                            @endif

                                        </div>

                                    </button>
                                @else
                                    {{-- PATIENT WITHOUT ASSOCIATED USER OR APPOINTMENT --}}
                                    <div class="payment-patient-cell">

                                        <img src="{{ $payment->patient_image_url }}"
                                            alt="{{ $payment->patient_name }}" class="payment-patient-image"
                                            loading="lazy">

                                        <div class="payment-patient-details">

                                            <strong>{{ $payment->patient_name }}</strong>

                                            @if ($payment->patient_phone)
                                                <small>
                                                    <i class="fas fa-phone-alt"></i>
                                                    {{ $payment->patient_phone }}
                                                </small>
                                            @else
                                                <small class="payment-muted-text">
                                                    No phone number
                                                </small>
                                            @endif

                                        </div>

                                    </div>
                                @endif

                            </td>


                            {{-- APPOINTMENT --}}
                            <td>
                                <span class="appointment-number">
                                    {{ $payment->appointment_number ?: 'N/A' }}
                                </span>
                            </td>


                            {{-- DOCTOR / SERVICE --}}
                            <td>

                                @if ($payment->provider_type === 'Doctor' && !empty($payment->provider_modal_data))
                                    {{-- DOCTOR PROVIDER --}}
                                    <button type="button" class="provider-cell provider-modal-trigger"
                                        data-bs-toggle="modal" data-bs-target="#doctorModal"
                                        data-name="{{ $payment->provider_modal_data['name'] ?? '' }}"
                                        data-email="{{ $payment->provider_modal_data['email'] ?? '' }}"
                                        data-speciality="{{ $payment->provider_modal_data['speciality'] ?? '' }}"
                                        data-image="{{ $payment->provider_modal_data['image'] ?? '' }}"
                                        data-default-image="{{ asset('uploads/images/default.jpg') }}"
                                        data-experience="{{ $payment->provider_modal_data['experience'] ?? 0 }}"
                                        data-patients="{{ $payment->provider_modal_data['patients'] ?? 0 }}"
                                        data-success-rate="{{ $payment->provider_modal_data['success_rate'] ?? 0 }}"
                                        data-fee="{{ $payment->provider_modal_data['fee'] ?? 0 }}"
                                        data-qualification="{{ $payment->provider_modal_data['qualification'] ?? '' }}"
                                        data-location="{{ $payment->provider_modal_data['location'] ?? '' }}"
                                        data-availability="{{ $payment->provider_modal_data['availability'] ?? '' }}"
                                        data-about="{{ $payment->provider_modal_data['about'] ?? '' }}"
                                        aria-label="View doctor details">

                                        <div class="provider-image">
                                            <img src="{{ $payment->provider_image_url ?: asset('uploads/images/default.jpg') }}"
                                                alt="{{ $payment->provider_name }}" loading="lazy">
                                        </div>

                                        <div class="provider-details">
                                            <strong>{{ $payment->provider_name ?: 'N/A' }}</strong>
                                            <small>Doctor</small>
                                        </div>

                                    </button>
                                @elseif ($payment->provider_type === 'Service' && !empty($payment->provider_modal_data))
                                    {{-- SERVICE PROVIDER --}}
                                    <button type="button" class="provider-cell provider-modal-trigger"
                                        data-bs-toggle="modal" data-bs-target="#serviceModal"
                                        data-title="{{ $payment->provider_modal_data['title'] ?? '' }}"
                                        data-price="{{ $payment->provider_modal_data['price'] ?? '0.00' }}"
                                        data-image="{{ $payment->provider_modal_data['image'] ?? '' }}"
                                        data-default-image="{{ asset('uploads/images/default.jpg') }}"
                                        data-description="{{ $payment->provider_modal_data['description'] ?? '' }}"
                                        data-instructions="{{ $payment->provider_modal_data['instructions'] ?? '' }}"
                                        aria-label="View service details">

                                        <div class="provider-image">
                                            <img src="{{ $payment->provider_image_url ?: asset('uploads/images/default.jpg') }}"
                                                alt="{{ $payment->provider_name }}" loading="lazy">
                                        </div>

                                        <div class="provider-details">
                                            <strong>{{ $payment->provider_name ?: 'N/A' }}</strong>
                                            <small>Service</small>
                                        </div>

                                    </button>
                                @else
                                    {{-- DEFAULT PROVIDER --}}
                                    <div class="provider-cell">

                                        <div class="provider-image">
                                            <img src="{{ $payment->provider_image_url ?: asset('uploads/images/default.jpg') }}"
                                                alt="{{ $payment->provider_name ?: 'Provider' }}" loading="lazy">
                                        </div>

                                        <div class="provider-details">
                                            <strong>{{ $payment->provider_name ?: 'N/A' }}</strong>
                                            <small>{{ $payment->provider_type ?: 'Provider' }}</small>
                                        </div>

                                    </div>
                                @endif

                            </td>


                            {{-- TRANSACTION ID --}}
                            <td>
                                <span class="transaction-id" title="{{ $payment->transaction_display }}">

                                    {{ $payment->transaction_display ?: 'N/A' }}

                                </span>
                            </td>


                            {{-- PAYMENT REFERENCE --}}
                            <td>
                                <span class="payment-reference" title="{{ $payment->reference_display }}">

                                    {{ $payment->reference_display ?: 'N/A' }}

                                </span>
                            </td>


                            {{-- AMOUNT --}}
                            <td>
                                <strong class="payment-amount">
                                    ৳{{ $payment->formatted_amount }}
                                </strong>
                            </td>


                            {{-- PAYMENT METHOD --}}
                            <td>
                                <span class="payment-method-badge badge-{{ $payment->method_badge }}">
                                    {{ $payment->method_label }}
                                </span>
                            </td>


                            {{-- PAYMENT STATUS --}}
                            <td>
                                <span class="payment-status-badge payment-status-{{ $payment->status_badge }}">

                                    <span class="payment-status-dot"></span>

                                    {{ $payment->status_label }}

                                </span>
                            </td>


                            {{-- DATE & TIME --}}
                            <td>
                                <div class="payment-date-cell">

                                    <strong>
                                        {{ $payment->formatted_date }}
                                    </strong>

                                    <small>
                                        <i class="far fa-clock"></i>
                                        {{ $payment->formatted_time }}
                                    </small>

                                </div>
                            </td>


                            {{-- ACTIONS --}}
                            <td class="payment-action-cell">

                                <div class="payment-actions">

                                    {{-- VIEW PAYMENT --}}
                                    <a href="{{ route('payments.show', $payment->id) }}"
                                        class="payment-action-btn payment-view-btn" title="View Payment"
                                        aria-label="View payment">

                                        <i class="fas fa-eye"></i>
                                        <span>View</span>

                                    </a>


                                    {{-- DELETE PAYMENT --}}
                                    <form action="{{ route('payments.destroy', $payment->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this payment?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="payment-action-btn payment-delete-btn"
                                            title="Delete Payment" aria-label="Delete payment">

                                            <i class="fas fa-trash-alt"></i>
                                            <span>Delete</span>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>


                    @empty

                        {{-- EMPTY STATE --}}
                        <tr>
                            <td colspan="11">

                                <div class="payment-empty-state">

                                    <div class="payment-empty-icon">
                                        <i class="fas fa-receipt"></i>
                                    </div>

                                    <strong>No Payment Records Found</strong>

                                    <span>
                                        There are currently no payment transactions matching your records.
                                    </span>

                                </div>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- TABLE FOOTER --}}
    <div class="payment-table-footer">

        {{-- PAGINATION SUMMARY --}}
        <div class="payment-table-summary">

            @if ($payments->total() > 0)
                Showing
                <strong>{{ $payments->firstItem() }}</strong>
                to
                <strong>{{ $payments->lastItem() }}</strong>
                of
                <strong>{{ $payments->total() }}</strong>
                payments
            @else
                No payments available
            @endif

        </div>


        {{-- BOOTSTRAP 5 PAGINATION --}}
        @if ($payments->hasPages())
            <div class="payment-pagination">
                {{ $payments->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

</div>
