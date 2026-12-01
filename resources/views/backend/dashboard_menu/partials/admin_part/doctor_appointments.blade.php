@if ($doctorAppointments->count())

    {{-- DOCTOR SECTION HEADER --}}
    <div class="col-12 mb-4">
        <div class="appointment-section-header">
            <div class="appointment-section-title">
                <div class="appointment-section-icon">
                    <i class="fas fa-user-md"></i>
                </div>

                <div class="appointment-section-info">
                    <h4>Doctor Consultations</h4>
                    <p>Manage and review your doctor appointments</p>
                </div>
            </div>

            <div class="appointment-section-count" id="doctorAppointmentCount">
                <i class="fas fa-calendar-check"></i>
                <span>{{ $doctorAppointments->total() }} Appointments</span>
            </div>
        </div>
    </div>

    {{-- DOCTOR APPOINTMENT CARDS --}}
    @foreach ($doctorAppointments as $appointment)
        @php
            $doctor = $appointment->doctor;
            $patient = $appointment->user;

            $doctorImage = $doctor && $doctor->image ? asset($doctor->image) : asset('uploads/images/default.jpg');

            $patientImage =
                $patient && $patient->profile_picture
                    ? asset($patient->profile_picture)
                    : asset('uploads/images/default.jpg');
        @endphp

        <div class="col-lg-3 col-md-6 mb-4 appointment-card" data-type="doctor"
            data-patient="{{ strtolower($appointment->name ?? '') }}"
            data-status="{{ strtolower($appointment->status ?? '') }}"
            data-date="{{ $appointment->appointment_date ? \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d') : '' }}"
            data-search="{{ strtolower(($appointment->name ?? '') . ' ' . ($doctor->name ?? '') . ' ' . ($doctor->speciality ?? '')) }}">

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

                    {{-- DOCTOR PROFILE: GLOBAL MODAL TRIGGER --}}
                    @if ($doctor)
                        <button type="button" class="provider-cell provider-modal-trigger appointment-doctor-profile"
                            data-bs-toggle="modal" data-bs-target="#doctorModal" data-name="{{ $doctor->name ?? '' }}"
                            data-email="{{ $doctor->email ?? '' }}" data-speciality="{{ $doctor->speciality ?? '' }}"
                            data-image="{{ $doctorImage }}"
                            data-default-image="{{ asset('uploads/images/default.jpg') }}"
                            data-experience="{{ $doctor->experience_years ?? 0 }}"
                            data-patients="{{ $doctor->total_patients ?? 0 }}"
                            data-success-rate="{{ $doctor->success_rate ?? 0 }}"
                            data-fee="{{ $doctor->consultation_fee ?? 0 }}"
                            data-qualification="{{ $doctor->qualification ?? '' }}"
                            data-location="{{ $doctor->location ?? '' }}"
                            data-availability="{{ $doctor->availability ?? '' }}"
                            data-about="{{ $doctor->about ?? '' }}">

                            <span class="appointment-doctor-image">
                                <img src="{{ $doctorImage }}" alt="{{ $doctor->name ?? 'Doctor' }}"
                                    onerror="this.src='{{ asset('uploads/images/default.jpg') }}'">
                            </span>

                            <span class="appointment-doctor-details">
                                <strong>{{ $doctor->name ?? 'N/A' }}</strong>

                                <small>
                                    {{ $doctor->speciality ?? 'General Practitioner' }}
                                </small>

                                <small class="appointment-profile-hint">
                                    <i class="fas fa-eye"></i>
                                    View doctor profile
                                </small>
                            </span>

                            <span class="appointment-profile-arrow">
                                <i class="fas fa-chevron-right"></i>
                            </span>

                        </button>
                    @else
                        <div class="appointment-doctor-profile appointment-doctor-static">
                            <span class="appointment-doctor-image">
                                <img src="{{ asset('uploads/images/default.jpg') }}" alt="Doctor">
                            </span>

                            <span class="appointment-doctor-details">
                                <strong>Doctor unavailable</strong>
                                <small>Profile information not available</small>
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
        <div class="doctor-appointment-paginator">
            {{ $doctorAppointments->onEachSide(1)->links() }}
        </div>
    </div>

@endif
