<div class="appointment-box user-all-appointment-card user-appointment-section-spacing">

    <div class="appointment-box-header">
        <div>
            <h5>My All Appointments</h5>
            <p>Manage and review your appointment history</p>
        </div>

        <div class="appointment-box-header-icon">
            <i class="fas fa-notes-medical"></i>
        </div>
    </div>

    @if ($appointments->count())

        <div class="appointment-table-wrapper">

            <div class="table-responsive">

                <table class="table appointment-table">

                    <thead>
                        <tr>
                            <th>Provider</th>
                            <th>Speciality / Details</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($appointments as $appointment)
                            <tr>

                                {{-- PROVIDER --}}
                                <td>

                                    @if ($appointment->type === 'doctor' && $appointment->doctor && !empty($appointment->provider_modal_data))
                                        <button type="button" class="appointment-provider-trigger" data-bs-toggle="modal"
                                            data-bs-target="#doctorModal"
                                            data-name="{{ $appointment->provider_modal_data['name'] ?? '' }}"
                                            data-email="{{ $appointment->provider_modal_data['email'] ?? '' }}"
                                            data-speciality="{{ $appointment->provider_modal_data['speciality'] ?? '' }}"
                                            data-image="{{ $appointment->provider_modal_data['image'] ?? '' }}"
                                            data-default-image="{{ asset('uploads/images/default.jpg') }}"
                                            data-experience="{{ $appointment->provider_modal_data['experience'] ?? 0 }}"
                                            data-patients="{{ $appointment->provider_modal_data['patients'] ?? 0 }}"
                                            data-success-rate="{{ $appointment->provider_modal_data['success_rate'] ?? 0 }}"
                                            data-fee="{{ $appointment->provider_modal_data['fee'] ?? 0 }}"
                                            data-qualification="{{ $appointment->provider_modal_data['qualification'] ?? '' }}"
                                            data-location="{{ $appointment->provider_modal_data['location'] ?? '' }}"
                                            data-availability="{{ $appointment->provider_modal_data['availability'] ?? '' }}"
                                            data-about="{{ $appointment->provider_modal_data['about'] ?? '' }}"
                                            aria-label="View doctor details">

                                            <span class="appointment-provider-image">
                                                <img src="{{ $appointment->provider_image_url }}"
                                                    alt="{{ $appointment->provider_name }}" loading="lazy"
                                                    onerror="this.onerror=null;this.src='{{ asset('uploads/images/default.jpg') }}';">
                                            </span>

                                            <span class="appointment-provider-details">
                                                <strong>{{ $appointment->provider_name }}</strong>
                                                <small>View doctor</small>
                                            </span>

                                        </button>
                                    @elseif ($appointment->type === 'service' && $appointment->service && !empty($appointment->provider_modal_data))
                                        <button type="button" class="appointment-provider-trigger"
                                            data-bs-toggle="modal" data-bs-target="#serviceModal"
                                            data-title="{{ $appointment->provider_modal_data['title'] ?? '' }}"
                                            data-price="{{ $appointment->provider_modal_data['price'] ?? '0.00' }}"
                                            data-image="{{ $appointment->provider_modal_data['image'] ?? '' }}"
                                            data-default-image="{{ asset('uploads/images/default.jpg') }}"
                                            data-description="{{ $appointment->provider_modal_data['description'] ?? '' }}"
                                            data-instructions="{{ $appointment->provider_modal_data['instructions'] ?? '' }}"
                                            aria-label="View service details">

                                            <span class="appointment-provider-image">
                                                <img src="{{ $appointment->provider_image_url }}"
                                                    alt="{{ $appointment->provider_name }}" loading="lazy"
                                                    onerror="this.onerror=null;this.src='{{ asset('uploads/images/default.jpg') }}';">
                                            </span>

                                            <span class="appointment-provider-details">
                                                <strong>{{ $appointment->provider_name }}</strong>
                                                <small>View service</small>
                                            </span>

                                        </button>
                                    @else
                                        <div class="appointment-provider-trigger appointment-provider-static">
                                            <span class="appointment-provider-image">
                                                <img src="{{ $appointment->provider_image_url }}"
                                                    alt="{{ $appointment->provider_name ?? 'Provider' }}"
                                                    loading="lazy">
                                            </span>

                                            <span class="appointment-provider-details">
                                                <strong>{{ $appointment->provider_name ?? 'N/A' }}</strong>
                                                <small>{{ $appointment->provider_type ?? 'Provider' }}</small>
                                            </span>
                                        </div>
                                    @endif

                                </td>

                                {{-- SPECIALITY / SERVICE DESCRIPTION --}}
                                <td>
                                    @if ($appointment->type === 'doctor')
                                        <span class="appointment-secondary-text">
                                            {{ $appointment->doctor->speciality ?? 'N/A' }}
                                        </span>
                                    @elseif ($appointment->type === 'service')
                                        <span class="appointment-secondary-text">
                                            {{ $appointment->service->title ?? 'N/A' }}
                                        </span>
                                    @else
                                        <span class="appointment-secondary-text">N/A</span>
                                    @endif
                                </td>

                                {{-- TYPE --}}
                                <td>
                                    <span
                                        class="appointment-type-badge
                                        {{ $appointment->type === 'doctor' ? 'type-doctor' : 'type-service' }}">
                                        {{ ucfirst($appointment->type ?? 'N/A') }}
                                    </span>
                                </td>

                                {{-- DATE --}}
                                <td>
                                    <span class="appointment-date-text">
                                        <i class="far fa-calendar-alt"></i>
                                        {{ $appointment->appointment_date ? $appointment->appointment_date->format('d M Y') : 'N/A' }}
                                    </span>
                                </td>

                                {{-- TIME --}}
                                <td>
                                    <span class="appointment-time-text">
                                        <i class="far fa-clock"></i>
                                        {{ $appointment->appointment_time
                                            ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
                                            : 'N/A' }}
                                    </span>
                                </td>

                                {{-- AMOUNT --}}
                                <td>

                                    @if ($paidAppointmentIds->contains($appointment->id))
                                        <span class="appointment-amount appointment-amount-paid">
                                            ৳{{ number_format((float) $appointment->amount, 2) }}
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                    @elseif ($appointment->payment_method === 'Online')
                                        <span class="appointment-amount appointment-amount-online">
                                            ৳{{ number_format((float) $appointment->amount, 2) }}
                                            <i class="fas fa-check-circle"></i>
                                        </span>
                                    @elseif ($appointment->status === 'confirmed')
                                        <span class="appointment-amount appointment-amount-cash-received">
                                            ৳{{ number_format((float) $appointment->amount, 2) }}
                                            <i class="fas fa-money-bill-wave"></i>
                                        </span>
                                    @elseif ($appointment->status === 'pending')
                                        <span class="appointment-amount appointment-amount-cash-pending">
                                            ৳{{ number_format((float) $appointment->amount, 2) }}
                                            <i class="far fa-clock"></i>
                                        </span>
                                    @else
                                        <span class="appointment-amount appointment-amount-pending">
                                            ৳{{ number_format((float) $appointment->amount, 2) }}
                                        </span>
                                    @endif

                                </td>

                                {{-- STATUS --}}
                                <td>

                                    <span
                                        class="appointment-status
                                        {{ $appointment->status === 'confirmed' ? 'status-confirmed' : '' }}
                                        {{ $appointment->status === 'cancelled' ? 'status-cancelled' : '' }}
                                        {{ $appointment->status === 'pending' ? 'status-pending' : '' }}">

                                        <span class="status-dot"></span>
                                        {{ ucfirst($appointment->status ?? 'Pending') }}

                                    </span>

                                </td>

                                {{-- ACTIONS --}}
                                <td class="appointment-actions-cell">
                                    <div class="appointment-actions">
                                        <a href="{{ route('appointments.show', $appointment->id) }}"
                                            class="appointment-action-btn action-view" title="View appointment">
                                            <i class="fas fa-eye"></i>
                                            <span>View Appointment</span>
                                        </a>

                                        @if ($appointment->status === 'pending')
                                            <form action="{{ route('appointments.cancel', $appointment->id) }}"
                                                method="POST" class="appointment-cancel-form"
                                                onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                                                @csrf
                                                <button type="submit" class="appointment-action-btn action-cancel"
                                                    title="Cancel appointment">
                                                    <i class="fas fa-times"></i>
                                                    <span>Cancel Appointment</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        @if ($appointments->hasPages())
            <div class="appointment-pagination">
                <div class="appointment-pagination-info">
                    Showing
                    <strong>{{ $appointments->firstItem() }}</strong>
                    to
                    <strong>{{ $appointments->lastItem() }}</strong>
                    of
                    <strong>{{ $appointments->total() }}</strong>
                    appointments
                </div>

                <div class="appointment-pagination-links">
                    {{ $appointments->links() }}
                </div>
            </div>
        @endif
    @else
        <div class="appointment-table-empty">
            <div class="appointment-table-empty-icon">
                <i class="far fa-calendar-times"></i>
            </div>

            <h6>No Appointments Yet</h6>

            <p>
                You don't have any appointments at the moment.
                Book an appointment with one of our doctors or services to get started.
            </p>

            <a href="{{ route('appointment') }}" class="appointment-empty-book-btn">
                <i class="fas fa-calendar-plus"></i>
                Book an Appointment
            </a>
        </div>

    @endif

</div>
