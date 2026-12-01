<div class="payment-table-card">

    {{-- Table Header --}}
    <div class="payment-table-header">
        <div class="payment-table-heading">
            <div class="payment-table-heading-icon">
                <i class="fas fa-receipt"></i>
            </div>

            <div>
                <h3>Payment Transactions</h3>
                <p>Review and manage online payment records</p>
            </div>
        </div>

        <div class="payment-table-header-meta">
            <span class="payment-total-badge">
                <i class="fas fa-layer-group"></i>
                {{ $payments->total() }} Payments
            </span>
        </div>
    </div>

    {{-- Table --}}
    <div class="payment-table-container">
        <div class="table-responsive payment-table-responsive">

            {{-- Important: Do not use id="dataTables" here.
                 This table uses Laravel server-side pagination. --}}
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

                            {{-- Serial --}}
                            <td class="payment-serial">
                                {{ $loop->iteration }}
                            </td>

                            {{-- Patient --}}
                            <td>
                                <div class="payment-patient-cell">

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

                                </div>
                            </td>

                            {{-- Appointment --}}
                            <td>
                                <span class="appointment-number">
                                    {{ $payment->appointment_number }}
                                </span>
                            </td>

                            {{-- Doctor / Service --}}
                            <td>
                                <div class="provider-cell">

                                    <div class="provider-image">
                                        <img src="{{ $payment->provider_image_url }}"
                                            alt="{{ $payment->provider_name }}" loading="lazy">
                                    </div>

                                    <div class="provider-details">
                                        <strong>{{ $payment->provider_name }}</strong>
                                        <small>{{ $payment->provider_type }}</small>
                                    </div>

                                </div>
                            </td>

                            {{-- Transaction ID --}}
                            <td>
                                <span class="transaction-id" title="{{ $payment->transaction_display }}">
                                    {{ $payment->transaction_display }}
                                </span>
                            </td>

                            {{-- Reference --}}
                            <td>
                                <span class="payment-reference" title="{{ $payment->reference_display }}">
                                    {{ $payment->reference_display }}
                                </span>
                            </td>

                            {{-- Amount --}}
                            <td>
                                <strong class="payment-amount">
                                    ৳{{ $payment->formatted_amount }}
                                </strong>
                            </td>

                            {{-- Payment Method --}}
                            <td>
                                <span class="payment-method-badge badge-{{ $payment->method_badge }}">
                                    {{ $payment->method_label }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td>
                                <span class="payment-status-badge payment-status-{{ $payment->status_badge }}">
                                    <span class="payment-status-dot"></span>
                                    {{ $payment->status_label }}
                                </span>
                            </td>

                            {{-- Date --}}
                            <td>
                                <div class="payment-date-cell">
                                    <strong>{{ $payment->formatted_date }}</strong>
                                    <small>
                                        <i class="far fa-clock"></i>
                                        {{ $payment->formatted_time }}
                                    </small>
                                </div>
                            </td>

                            {{-- Actions --}}
                            <td class="payment-action-cell">
                                <div class="payment-actions">

                                    <a href="{{ route('payments.show', $payment->id) }}"
                                        class="payment-action-btn payment-view-btn" title="View Payment">
                                        <i class="fas fa-eye"></i>
                                        <span>View</span>
                                    </a>

                                    <form action="{{ route('payments.destroy', $payment->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this payment?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="payment-action-btn payment-delete-btn"
                                            title="Delete Payment">
                                            <i class="fas fa-trash-alt"></i>
                                            <span>Delete</span>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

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

    {{-- Pagination Footer --}}
    <div class="payment-table-footer">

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

        @if ($payments->hasPages())
            <div class="payment-pagination">
                {{ $payments->links() }}
            </div>
        @endif

    </div>

</div>
