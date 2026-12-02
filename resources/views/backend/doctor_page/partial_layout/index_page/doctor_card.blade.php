
<div class="doctor-grid-item"
    data-search="{{ strtolower($doctor->name . ' ' . $doctor->email . ' ' . $doctor->speciality . ' ' . $doctor->qualification . ' ' . $doctor->availability) }}">
    <div class="doctor-grid-card">
        <div class="doctor-grid-profile">
            <button type="button"
                class="doctor-grid-image doctor-modal-trigger"
                data-bs-toggle="modal"
                data-bs-target="#doctorModal"
                data-name="{{ $doctor->doctor_modal_data['name'] ?? '' }}"
                data-email="{{ $doctor->doctor_modal_data['email'] ?? '' }}"
                data-speciality="{{ $doctor->doctor_modal_data['speciality'] ?? '' }}"
                data-image="{{ $doctor->doctor_modal_data['image'] ?? '' }}"
                data-default-image="{{ asset('uploads/images/default.jpg') }}"
                data-experience="{{ $doctor->doctor_modal_data['experience'] ?? 0 }}"
                data-patients="{{ $doctor->doctor_modal_data['patients'] ?? 0 }}"
                data-success-rate="{{ $doctor->doctor_modal_data['success_rate'] ?? 0 }}"
                data-fee="{{ $doctor->doctor_modal_data['fee'] ?? 0 }}"
                data-qualification="{{ $doctor->doctor_modal_data['qualification'] ?? '' }}"
                data-location="{{ $doctor->doctor_modal_data['location'] ?? '' }}"
                data-availability="{{ $doctor->doctor_modal_data['availability'] ?? '' }}"
                data-about="{{ $doctor->doctor_modal_data['about'] ?? '' }}"
                aria-label="View {{ $doctor->name }} details">

                <img src="{{ $doctor->doctor_image_url ?? asset('uploads/images/default.jpg') }}"
                    alt="{{ $doctor->name }}"
                    loading="lazy"
                    onerror="this.onerror=null;this.src='{{ asset('uploads/images/default.jpg') }}';">

            </button>

            <span class="doctor-grid-status {{ $doctor->availability == 'Available' ? 'available' : 'unavailable' }}">
                <span></span>
                {{ $doctor->availability ?: 'Unavailable' }}
            </span>

        </div>

        <div class="doctor-grid-content">
            <div class="doctor-grid-name">
                <h4>{{ $doctor->name }}</h4>
                <span>{{ $doctor->speciality ?: 'General Practitioner' }}</span>
            </div>

            <div class="doctor-grid-qualification">
                <i class="fas fa-graduation-cap"></i>
                {{ $doctor->qualification ?: 'Qualification not available' }}
            </div>

            <div class="doctor-grid-statistics">

                <div>
                    <strong>{{ $doctor->experience_years ?? 0 }}</strong>
                    <span>Experience</span>
                </div>

                <div>
                    <strong>{{ $doctor->total_patients ?? 0 }}+</strong>
                    <span>Patients</span>
                </div>

                <div>
                    <strong>{{ number_format($doctor->success_rate ?? 0, 0) }}%</strong>
                    <span>Success Rate</span>
                </div>

            </div>

            <div class="doctor-grid-fee">
                <span>Consultation Fee</span>
                <strong>৳ {{ number_format($doctor->consultation_fee ?? 0, 2) }}</strong>
            </div>

            <div class="doctor-grid-divider"></div>

            <div class="doctor-grid-actions">

                <button type="button"
                    class="doctor-card-action doctor-card-view doctor-modal-trigger"
                    data-bs-toggle="modal"
                    data-bs-target="#doctorModal"
                    data-name="{{ $doctor->doctor_modal_data['name'] ?? '' }}"
                    data-email="{{ $doctor->doctor_modal_data['email'] ?? '' }}"
                    data-speciality="{{ $doctor->doctor_modal_data['speciality'] ?? '' }}"
                    data-image="{{ $doctor->doctor_modal_data['image'] ?? '' }}"
                    data-default-image="{{ asset('uploads/images/default.jpg') }}"
                    data-experience="{{ $doctor->doctor_modal_data['experience'] ?? 0 }}"
                    data-patients="{{ $doctor->doctor_modal_data['patients'] ?? 0 }}"
                    data-success-rate="{{ $doctor->doctor_modal_data['success_rate'] ?? 0 }}"
                    data-fee="{{ $doctor->doctor_modal_data['fee'] ?? 0 }}"
                    data-qualification="{{ $doctor->doctor_modal_data['qualification'] ?? '' }}"
                    data-location="{{ $doctor->doctor_modal_data['location'] ?? '' }}"
                    data-availability="{{ $doctor->doctor_modal_data['availability'] ?? '' }}"
                    data-about="{{ $doctor->doctor_modal_data['about'] ?? '' }}">
                    <i class="fas fa-eye"></i>
                    View
                </button>

                @role('admin')
                    <a href="{{ route('doctors.edit', $doctor->id) }}"
                        class="doctor-card-action doctor-card-edit">
                        <i class="fas fa-edit"></i>
                        Edit
                    </a>

                    <form action="{{ route('doctors.destroy', $doctor->id) }}"
                        method="POST"
                        onsubmit="return confirm('Delete this doctor?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="doctor-card-action doctor-card-delete">
                            <i class="fas fa-trash"></i>
                            Delete
                        </button>
                    </form>
                @endrole

                @role('doctor')
                    <a href="{{ route('doctors.edit', $doctor->id) }}"
                        class="doctor-card-action doctor-card-edit">
                        <i class="fas fa-edit"></i>
                        Edit
                    </a>
                @endrole

            </div>
        </div>
    </div>
</div>
