<div class="user-latest-appointment-card">
    <div class="user-appointment-card-header">
        <div>
            <h5>Latest Appointments</h5>
            <p>Your recently booked appointments</p>
        </div>

        <div class="user-appointment-header-icon">
            <i class="fas fa-calendar-check"></i>
        </div>
    </div>

    <div class="user-latest-appointment-body">

        @forelse ($latestAppointments as $appointment)
            <div class="user-latest-appointment-item">

                {{-- PROVIDER INFORMATION --}}
                <div class="user-latest-provider">

                    @if ($appointment->type === 'doctor' && $appointment->doctor && !empty($appointment->provider_modal_data))
                        <button type="button" class="user-provider-trigger" data-bs-toggle="modal"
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

                            <span class="user-latest-provider-image">
                                <img src="{{ $appointment->provider_image_url }}"
                                    alt="{{ $appointment->provider_name }}" loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('uploads/images/default.jpg') }}';">
                            </span>

                            <span class="user-latest-provider-details">
                                <strong>{{ $appointment->provider_name }}</strong>
                                <small>Doctor</small>
                            </span>

                        </button>
                    @elseif ($appointment->type === 'service' && $appointment->service && !empty($appointment->provider_modal_data))
                        <button type="button" class="user-provider-trigger" data-bs-toggle="modal"
                            data-bs-target="#serviceModal"
                            data-title="{{ $appointment->provider_modal_data['title'] ?? '' }}"
                            data-price="{{ $appointment->provider_modal_data['price'] ?? '0.00' }}"
                            data-image="{{ $appointment->provider_modal_data['image'] ?? '' }}"
                            data-default-image="{{ asset('uploads/images/default.jpg') }}"
                            data-description="{{ $appointment->provider_modal_data['description'] ?? '' }}"
                            data-instructions="{{ $appointment->provider_modal_data['instructions'] ?? '' }}"
                            aria-label="View service details">

                            <span class="user-latest-provider-image">
                                <img src="{{ $appointment->provider_image_url }}"
                                    alt="{{ $appointment->provider_name }}" loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('uploads/images/default.jpg') }}';">
                            </span>

                            <span class="user-latest-provider-details">
                                <strong>{{ $appointment->provider_name }}</strong>
                                <small>Service</small>
                            </span>

                        </button>
                    @else
                        <div class="user-provider-trigger user-provider-static">
                            <span class="user-latest-provider-image">
                                <img src="{{ $appointment->provider_image_url }}"
                                    alt="{{ $appointment->provider_name ?? 'Provider' }}" loading="lazy">
                            </span>

                            <span class="user-latest-provider-details">
                                <strong>{{ $appointment->provider_name ?? 'N/A' }}</strong>
                                <small>{{ $appointment->provider_type ?? 'Provider' }}</small>
                            </span>
                        </div>
                    @endif

                    <div class="user-latest-appointment-meta">
                        <span>
                            <i class="far fa-calendar-alt"></i>
                            {{ $appointment->appointment_date ? $appointment->appointment_date->format('d M Y') : 'Date not set' }}
                        </span>

                        <span>
                            <i class="far fa-clock"></i>
                            {{ $appointment->appointment_time
                                ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
                                : 'Time not set' }}
                        </span>
                    </div>

                </div>

                {{-- STATUS AND AMOUNT --}}
                <div class="user-latest-appointment-right">

                    <span
                        class="user-appointment-status
                        {{ $appointment->status === 'confirmed' ? 'status-confirmed' : '' }}
                        {{ $appointment->status === 'cancelled' ? 'status-cancelled' : '' }}
                        {{ $appointment->status === 'pending' ? 'status-pending' : '' }}">
                        <span class="status-dot"></span>
                        {{ ucfirst($appointment->status ?? 'Pending') }}
                    </span>

                    <strong class="user-latest-appointment-amount">
                        ৳{{ number_format((float) $appointment->amount, 2) }}
                    </strong>

                </div>

            </div>

        @empty

            <div class="user-latest-empty">
                <div class="user-latest-empty-icon">
                    <i class="far fa-calendar-times"></i>
                </div>
                <h6>No Recent Appointments</h6>
                <p>Your recent appointments will appear here.</p>
                <a href="{{ route('appointment') }}">
                    <i class="fas fa-plus"></i>
                    Book an Appointment
                </a>
            </div>
        @endforelse
    </div>
</div>
