
<table class="table doctor-table">

    <thead>
        <tr>
            <th>#</th>
            <th>Doctor</th>
            <th>Speciality</th>
            <th>Experience</th>
            <th>Patients</th>
            <th>Fee</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

        @forelse($doctors as $doctor)

            <tr class="doctor-table-row"
                data-search="{{ strtolower($doctor->name . ' ' . $doctor->email . ' ' . $doctor->speciality . ' ' . $doctor->qualification . ' ' . $doctor->availability) }}">

                <td>
                    <span class="doctor-row-number">{{ $loop->iteration }}</span>
                </td>

                <td>
                    <div class="doctor-profile-cell">

                        <button type="button"
                            class="doctor-image-frame doctor-modal-trigger"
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

                            <img src="{{ $doctor->doctor_image_url ?? asset('uploads/images/default.jpg') }}"
                                alt="{{ $doctor->name }}"
                                onerror="this.onerror=null;this.src='{{ asset('uploads/images/default.jpg') }}';">

                        </button>

                        <div class="doctor-profile-info">
                            <strong>{{ $doctor->name }}</strong>
                            <small>{{ $doctor->qualification ?: 'Qualification not available' }}</small>
                        </div>

                    </div>
                </td>

                <td>
                    <span class="doctor-speciality">
                        {{ $doctor->speciality }}
                    </span>
                </td>

                <td>
                    <span class="doctor-info-value">
                        {{ $doctor->experience_years ?? 0 }}
                        <small>Years</small>
                    </span>
                </td>

                <td>
                    <span class="doctor-info-value">
                        {{ $doctor->total_patients ?? 0 }}+
                    </span>
                </td>

                <td>
                    <strong class="doctor-fee">
                        ৳ {{ number_format($doctor->consultation_fee ?? 0, 2) }}
                    </strong>
                </td>

                <td>
                    <span class="doctor-status {{ $doctor->availability == 'Available' ? 'doctor-status-available' : 'doctor-status-unavailable' }}">
                        <span class="doctor-status-dot"></span>
                        {{ $doctor->availability ?: 'Unavailable' }}
                    </span>
                </td>

                <td>
                    <div class="doctor-actions">

                        <a href="{{ route('doctors.show', $doctor->id) }}"
                            class="doctor-action-btn doctor-view-btn">
                            <i class="fas fa-eye"></i>
                            <span>View</span>
                        </a>

                        @role('admin')
                            <a href="{{ route('doctors.edit', $doctor->id) }}"
                                class="doctor-action-btn doctor-edit-btn">
                                <i class="fas fa-edit"></i>
                                <span>Edit</span>
                            </a>

                            <form action="{{ route('doctors.destroy', $doctor->id) }}"
                                method="POST"
                                onsubmit="return confirm('Delete this doctor?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="doctor-action-btn doctor-delete-btn">
                                    <i class="fas fa-trash"></i>
                                    <span>Delete</span>
                                </button>
                            </form>
                        @endrole

                        @role('doctor')
                            <a href="{{ route('doctors.edit', $doctor->id) }}"
                                class="doctor-action-btn doctor-edit-btn">
                                <i class="fas fa-edit"></i>
                                <span>Edit</span>
                            </a>
                        @endrole

                    </div>
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="8">
                    <div class="doctor-empty-state">
                        <div class="doctor-empty-icon">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <strong>No Doctors Found</strong>
                        <span>There are currently no doctors to display.</span>
                    </div>
                </td>
            </tr>

        @endforelse

    </tbody>

</table>
