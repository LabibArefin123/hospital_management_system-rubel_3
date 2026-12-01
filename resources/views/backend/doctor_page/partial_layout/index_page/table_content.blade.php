<table class="table doctor-table" id="dataTables">
    <thead>
        <tr>
            <th>#</th>
            <th>Doctor</th>
            <th>Speciality</th>
            <th>Experience</th>
            <th>Patients</th>
            <th>Fee</th>
            <th>Status</th>
            <th width="210">Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($doctors as $doctor)
            <tr>
                <td>
                    <span class="doctor-row-number"> {{ $loop->iteration }} </span>
                </td>

                <td>
                    <div class="doctor-profile-cell">
                        <div class="doctor-image-frame">
                            <button type="button" class="doctor-cell doctor-modal-trigger" data-bs-toggle="modal"
                                data-bs-target="#doctorModal" data-name="{{ $doctor->doctor_modal_data['name'] ?? '' }}"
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

                                {{-- Doctor Image --}}
                                <div class="doctor-image">
                                    <img src="{{ $doctor->doctor_image_url ?? asset('uploads/images/default.jpg') }}"
                                        alt="{{ $doctor->name ?? 'Doctor' }}" loading="lazy"
                                        onerror="this.onerror=null; this.src='{{ asset('uploads/images/default.jpg') }}';">
                                </div>
                            </button>
                        </div>

                        <div class="doctor-profile-info">
                            <strong>{{ $doctor->name }}</strong>

                            <small>
                                {{ $doctor->qualification ?: 'Qualification not available' }}
                            </small>
                        </div>

                    </div>
                </td>

                <td>
                    <span class="doctor-speciality"> {{ $doctor->speciality }} </span>
                </td>

                <td>
                    <span class="doctor-info-value">
                        {{ $doctor->experience_years }}
                        <small>Years</small>
                    </span>
                </td>

                <td>
                    <span class="doctor-info-value">
                        {{ $doctor->total_patients }}+
                    </span>
                </td>

                <td>
                    <strong class="doctor-fee">
                        ৳ {{ number_format($doctor->consultation_fee, 2) }}
                    </strong>
                </td>

                <td>
                    @if ($doctor->availability == 'Available')
                        <span class="doctor-status doctor-status-available">
                            <span class="doctor-status-dot"></span>
                            Available
                        </span>
                    @else
                        <span class="doctor-status doctor-status-unavailable">
                            <span class="doctor-status-dot"></span>
                            Unavailable
                        </span>
                    @endif
                </td>

                <td>
                    <div class="doctor-actions">

                        {{-- This is for admin actions --}}
                        @role('admin')
                            <a href="{{ route('doctors.show', $doctor->id) }}" class="doctor-action-btn doctor-view-btn"
                                title="View Doctor">
                                <i class="fas fa-eye"></i>
                                <span>View</span>
                            </a>

                            <a href="{{ route('doctors.edit', $doctor->id) }}" class="doctor-action-btn doctor-edit-btn"
                                title="Edit Doctor">
                                <i class="fas fa-edit"></i>
                                <span>Edit</span>
                            </a>

                            <form action="{{ route('doctors.destroy', $doctor->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="doctor-action-btn doctor-delete-btn" title="Delete Doctor"
                                    onclick="return confirm('Delete this doctor?')">
                                    <i class="fas fa-trash"></i>
                                    <span>Delete</span>
                                </button>
                            </form>
                        @endrole

                        {{-- This is for doctor actions --}}
                        @role('doctor')
                            <a href="{{ route('doctors.show', $doctor->id) }}" class="doctor-action-btn doctor-view-btn"
                                title="View Doctor">
                                <i class="fas fa-eye"></i>
                                <span>View</span>
                            </a>

                            <a href="{{ route('doctors.edit', $doctor->id) }}" class="doctor-action-btn doctor-edit-btn"
                                title="Edit Doctor">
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

                        <span>
                            There are currently no doctors to display.
                        </span>

                        <a href="{{ route('doctors.create') }}" class="doctor-empty-btn">
                            <i class="fas fa-plus"></i>
                            Add Doctor
                        </a>
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
