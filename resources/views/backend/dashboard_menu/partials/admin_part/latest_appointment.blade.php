<div class="card latest-appointment-card">

    <div class="card-header">
        <h3 class="card-title">Latest Appointments</h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover" id="dataTables">

                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Patient</th>
                        <th>Appointment Name</th>
                        <th>Appointment Type</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($latestAppointments as $appointment)

                        <tr class="appointment-row" data-patient="{{ strtolower($appointment->patient_name ?? '') }}"
                            data-status="{{ strtolower($appointment->status ?? '') }}"
                            data-date="{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d') }}">

                            {{-- SL --}}
                            <td>
                                {{ $loop->iteration }}
                            </td>

                            {{-- PATIENT --}}
                            <td>

                                @if (!empty($appointment->user_modal_data))
                                    <button type="button" class="payment-patient-cell user-modal-trigger"
                                        data-bs-toggle="modal" data-bs-target="#userModal"
                                        data-name="{{ $appointment->user_modal_data['name'] ?? '' }}"
                                        data-email="{{ $appointment->user_modal_data['email'] ?? '' }}"
                                        data-username="{{ $appointment->user_modal_data['username'] ?? '' }}"
                                        data-phone="{{ $appointment->user_modal_data['phone'] ?? '' }}"
                                        data-phone2="{{ $appointment->user_modal_data['phone_2'] ?? '' }}"
                                        data-image="{{ $appointment->user_modal_data['image'] ?? '' }}"
                                        data-default-image="{{ asset('uploads/images/default.jpg') }}"
                                        aria-label="View registered patient profile">

                                        <img src="{{ $appointment->patient_image_url }}"
                                            alt="{{ $appointment->patient_name }}" class="payment-patient-image"
                                            loading="lazy">

                                        <div class="payment-patient-details">

                                            <strong>
                                                {{ $appointment->patient_name }}
                                            </strong>

                                            @if ($appointment->patient_phone)
                                                <small>
                                                    <i class="fas fa-phone-alt"></i>
                                                    {{ $appointment->patient_phone }}
                                                </small>
                                            @else
                                                <small class="payment-muted-text">
                                                    No phone number
                                                </small>
                                            @endif

                                        </div>

                                    </button>
                                @elseif (!empty($appointment->non_user_modal_data))
                                    <button type="button" class="payment-patient-cell user-modal-trigger"
                                        data-bs-toggle="modal" data-bs-target="#nonUserModal"
                                        data-name="{{ $appointment->non_user_modal_data['name'] ?? '' }}"
                                        data-phone="{{ $appointment->non_user_modal_data['phone'] ?? '' }}"
                                        data-appointment="{{ $appointment->non_user_modal_data['appointment'] ?? '' }}"
                                        data-image="{{ $appointment->non_user_modal_data['image'] ?? '' }}"
                                        data-default-image="{{ asset('uploads/images/default.jpg') }}"
                                        aria-label="View guest patient profile">

                                        <img src="{{ $appointment->patient_image_url }}"
                                            alt="{{ $appointment->patient_name }}" class="payment-patient-image"
                                            loading="lazy">

                                        <div class="payment-patient-details">

                                            <strong>
                                                {{ $appointment->patient_name }}
                                            </strong>

                                            @if ($appointment->patient_phone)
                                                <small>
                                                    <i class="fas fa-phone-alt"></i>
                                                    {{ $appointment->patient_phone }}
                                                </small>
                                            @else
                                                <small class="payment-muted-text">
                                                    No phone number
                                                </small>
                                            @endif

                                        </div>

                                    </button>
                                @else
                                    <div class="payment-patient-cell">

                                        <img src="{{ $appointment->patient_image_url }}"
                                            alt="{{ $appointment->patient_name }}" class="payment-patient-image"
                                            loading="lazy">

                                        <div class="payment-patient-details">

                                            <strong>
                                                {{ $appointment->patient_name }}
                                            </strong>

                                            @if ($appointment->patient_phone)
                                                <small>
                                                    <i class="fas fa-phone-alt"></i>
                                                    {{ $appointment->patient_phone }}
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

                            {{-- APPOINTMENT NAME --}}
                            <td>

                                @if ($appointment->type === 'doctor' && $appointment->doctor && !empty($appointment->provider_modal_data))
                                    <button type="button" class="provider-cell provider-modal-trigger"
                                        data-bs-toggle="modal" data-bs-target="#doctorModal"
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

                                        <div class="provider-image">
                                            <img src="{{ $appointment->provider_image_url }}"
                                                alt="{{ $appointment->provider_name }}" loading="lazy"
                                                onerror="this.onerror=null; this.src='{{ asset('uploads/images/default.jpg') }}';">
                                        </div>

                                        <div class="provider-details">
                                            <strong>{{ $appointment->provider_name }}</strong>
                                            <small>Doctor</small>
                                        </div>

                                    </button>
                                @elseif ($appointment->type === 'service' && $appointment->service && !empty($appointment->provider_modal_data))
                                    <button type="button" class="provider-cell provider-modal-trigger"
                                        data-bs-toggle="modal" data-bs-target="#serviceModal"
                                        data-title="{{ $appointment->provider_modal_data['title'] ?? '' }}"
                                        data-price="{{ $appointment->provider_modal_data['price'] ?? '0.00' }}"
                                        data-image="{{ $appointment->provider_modal_data['image'] ?? '' }}"
                                        data-default-image="{{ asset('uploads/images/default.jpg') }}"
                                        data-description="{{ $appointment->provider_modal_data['description'] ?? '' }}"
                                        data-instructions="{{ $appointment->provider_modal_data['instructions'] ?? '' }}"
                                        aria-label="View service details">

                                        <div class="provider-image">
                                            <img src="{{ $appointment->provider_image_url }}"
                                                alt="{{ $appointment->provider_name }}" loading="lazy"
                                                onerror="this.onerror=null; this.src='{{ asset('uploads/images/default.jpg') }}';">
                                        </div>

                                        <div class="provider-details">
                                            <strong>{{ $appointment->provider_name }}</strong>
                                            <small>Service</small>
                                        </div>

                                    </button>
                                @else
                                    <div class="provider-cell">

                                        <div class="provider-image">
                                            <img src="{{ $appointment->provider_image_url ?? asset('uploads/images/default.jpg') }}"
                                                alt="{{ $appointment->provider_name ?? 'Provider' }}" loading="lazy">
                                        </div>

                                        <div class="provider-details">
                                            <strong>{{ $appointment->provider_name ?? 'N/A' }}</strong>
                                            <small>{{ $appointment->provider_type ?? 'Provider' }}</small>
                                        </div>

                                    </div>
                                @endif

                            </td>

                            {{-- APPOINTMENT TYPE --}}
                            <td>

                                @if ($appointment->type === 'doctor')
                                    <span class="badge badge-primary">

                                        Doctor
                                    </span>
                                @elseif ($appointment->type === 'service')
                                    <span class="badge badge-success">

                                        Service
                                    </span>
                                @else
                                    <span class="badge badge-secondary">
                                        {{ ucfirst($appointment->type ?? 'N/A') }}
                                    </span>
                                @endif

                            </td>

                            {{-- DATE --}}
                            <td>
                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}
                            </td>

                            {{-- TIME --}}
                            <td>
                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                            </td>

                            {{-- STATUS --}}
                            <td>

                                @if ($appointment->status === 'confirmed')
                                    <span class="badge badge-success">
                                        Confirmed
                                    </span>
                                @elseif ($appointment->status === 'cancelled')
                                    <span class="badge badge-danger">
                                        Cancelled
                                    </span>
                                @else
                                    <span class="badge badge-warning">
                                        Pending
                                    </span>
                                @endif

                            </td>

                            {{-- ACTIONS --}}
                            <td>

                                <a href="{{ route('appointments.show', $appointment->id) }}"
                                    class="btn btn-info btn-sm appointment-action-btn">

                                    <i class="fas fa-eye"></i>

                                    <span>View Appointment</span>

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="appointment-empty-state">
                                <i class="fas fa-calendar-times"></i>
                                <p>No appointments found</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
