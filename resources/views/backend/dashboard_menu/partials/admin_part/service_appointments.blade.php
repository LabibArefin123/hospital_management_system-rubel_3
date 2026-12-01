@if ($serviceAppointments->count())

    {{-- SERVICE SECTION HEADER --}}
    <div class="col-12 mt-5 mb-4">
        <div class="appointment-section-header service-header">

            <div class="appointment-section-title">
                <div class="appointment-section-icon">
                    <i class="fas fa-notes-medical"></i>
                </div>

                <div class="appointment-section-info">
                    <h4>Service Bookings</h4>
                    <p>Manage and review your booked healthcare services</p>
                </div>
            </div>

            <div class="appointment-section-count" id="serviceAppointmentCount">
                <i class="fas fa-calendar-check"></i>
                <span>{{ $serviceAppointments->total() }} Bookings</span>
            </div>

        </div>
    </div>

    {{-- SERVICE APPOINTMENT CARDS --}}
    @foreach ($serviceAppointments as $appointment)
        @php
            $service = $appointment->service;
            $patient = $appointment->user;

            $serviceImage = $service && $service->image ? asset($service->image) : asset('uploads/images/default.jpg');

            $patientImage =
                $patient && $patient->profile_picture
                    ? asset($patient->profile_picture)
                    : asset('uploads/images/default.jpg');

            $serviceInstructions = $service
                ? (is_array($service->instructions)
                    ? json_encode($service->instructions)
                    : $service->instructions ?? '')
                : '';
        @endphp

        <div class="col-lg-3 col-md-6 mb-4 appointment-card" data-type="service"
            data-patient="{{ strtolower($appointment->name ?? '') }}"
            data-date="{{ $appointment->appointment_date ? \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d') : '' }}"
            data-status="{{ strtolower($appointment->status ?? '') }}"
            data-search="{{ strtolower(($appointment->name ?? '') . ' ' . ($service->title ?? '')) }}">

            <div class="card shadow-sm border-0 h-100 rounded-lg">

                <div class="card-body">

                    {{-- PATIENT INFORMATION --}}
                    <div class="appointment-patient-info">

                        <div class="appointment-patient-left">

                            <img src="{{ $patientImage }}" alt="{{ $appointment->name }}"
                                class="appointment-patient-image">

                            <div class="appointment-patient-details">
                                <h5>{{ $appointment->name }}</h5>

                                <p>
                                    <i class="fas fa-venus-mars"></i>
                                    {{ ucfirst($appointment->gender ?? 'N/A') }}
                                </p>
                            </div>

                        </div>

                        <div class="appointment-patient-age">
                            <span>Age</span>
                            <strong>{{ $appointment->age ?? 'N/A' }}</strong>
                            <small>Years</small>
                        </div>

                    </div>

                    {{-- SERVICE PROFILE: GLOBAL MODAL TRIGGER --}}
                    @if ($service)
                        <button type="button" class="provider-cell provider-modal-trigger appointment-service-profile"
                            data-bs-toggle="modal" data-bs-target="#serviceModal"
                            data-title="{{ $service->title ?? '' }}"
                            data-price="{{ number_format((float) ($service->price ?? 0), 2, '.', '') }}"
                            data-image="{{ $serviceImage }}"
                            data-default-image="{{ asset('uploads/images/default.jpg') }}"
                            data-description="{{ $service->description ?? '' }}"
                            data-instructions="{{ $serviceInstructions }}">

                            <span class="appointment-service-image">
                                <img src="{{ $serviceImage }}" alt="{{ $service->title ?? 'Service' }}"
                                    onerror="this.src='{{ asset('uploads/images/default.jpg') }}'">
                            </span>

                            <span class="appointment-service-details">
                                <strong>{{ $service->title ?? 'N/A' }}</strong>

                                <small>Healthcare Service</small>

                                <small class="appointment-profile-hint">
                                    <i class="fas fa-eye"></i>
                                    View service details
                                </small>
                            </span>

                            <span class="appointment-profile-arrow">
                                <i class="fas fa-chevron-right"></i>
                            </span>

                        </button>
                    @else
                        <div class="appointment-service-profile appointment-service-static">
                            <span class="appointment-service-image">
                                <img src="{{ asset('uploads/images/default.jpg') }}" alt="Service">
                            </span>

                            <span class="appointment-service-details">
                                <strong>Service unavailable</strong>
                                <small>Service information not available</small>
                            </span>
                        </div>
                    @endif

                    {{-- DATE AND TIME --}}
                    <div class="d-flex justify-content-between mb-3 text-muted small">

                        <span>
                            <i class="far fa-calendar-alt mr-1"></i>

                            {{ $appointment->appointment_date
                                ? \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y')
                                : 'N/A' }}
                        </span>

                        <span>
                            <i class="far fa-clock mr-1"></i>

                            {{ $appointment->appointment_time
                                ? \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A')
                                : 'N/A' }}
                        </span>

                    </div>

                    {{-- AMOUNT --}}
                    <h5 class="text-success font-weight-bold mb-3">
                        ৳{{ number_format((float) $appointment->amount, 2) }}
                    </h5>

                </div>

                {{-- STATUS FOOTER --}}
                <div class="card-footer bg-white border-0 pt-2">

                    <div class="d-flex justify-content-between align-items-center">

                        {{-- STATUS BADGE --}}
                        <div>
                            @if ($appointment->status === 'confirmed')
                                <span class="badge badge-success px-3 py-2">
                                    Confirmed
                                </span>
                            @elseif ($appointment->status === 'cancelled')
                                <span class="badge badge-danger px-3 py-2">
                                    Cancelled
                                </span>
                            @else
                                <span class="badge badge-warning px-3 py-2">
                                    Pending
                                </span>
                            @endif
                        </div>

                        {{-- STATUS UPDATE SELECT --}}
                        <select class="form-control form-control-sm appointment-status"
                            data-id="{{ $appointment->id }}" data-current="{{ $appointment->status }}"
                            data-patient="{{ $appointment->name }}" data-age="{{ $appointment->age }}"
                            data-gender="{{ ucfirst($appointment->gender ?? '') }}" style="width:120px;">

                            <option value="pending" {{ $appointment->status === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="confirmed" {{ $appointment->status === 'confirmed' ? 'selected' : '' }}>
                                Confirmed
                            </option>

                            <option value="cancelled" {{ $appointment->status === 'cancelled' ? 'selected' : '' }}>
                                Cancelled
                            </option>

                        </select>

                    </div>

                </div>

            </div>

        </div>
    @endforeach

    {{-- PAGINATION --}}
    <div class="col-12">
        <div class="service-appointment-paginator">
            {{ $serviceAppointments->onEachSide(1)->links() }}
        </div>
    </div>

@endif
