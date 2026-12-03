<div class="card mb-4">
    <div class="card-header">
        <h4 class="show-section-title">
            @if ($appointment->type === 'doctor')
                <i class="fas fa-user-md"></i>
                Doctor Information
            @else
                <i class="fas fa-notes-medical"></i>
                Service Information
            @endif
        </h4>
    </div>

    <div class="card-body">
        {{-- DOCTOR INFORMATION --}}
        @if ($appointment->type === 'doctor')
            @if ($doctor)
                <div class="appointment-provider-profile">
                    <div class="appointment-provider-image">
                        <img src="{{ asset($doctor->image ?: 'uploads/images/default.jpg') }}" alt="{{ $doctor->name }}">
                    </div>

                    <div class="appointment-provider-details">
                        <h3 class="appointment-provider-name">    {{ $doctor->name }} </h3>

                        <span class="appointment-provider-tag">
                            <i class="fas fa-stethoscope mr-1"></i>
                            {{ $doctor->speciality ?? 'General Practitioner' }}
                        </span>

                        <div class="appointment-provider-info-grid">

                            <div>
                                <span class="show-label">Qualification</span>
                                <strong class="show-value"> {{ $doctor->qualification ?? 'N/A' }}</strong>
                            </div>

                            <div>
                                <span class="show-label">Experience</span>
                                <strong class="show-value">  {{ $doctor->experience_years ?? 0 }} Years </strong>
                            </div>

                            <div>
                                <span class="show-label">Location</span>
                                <strong class="show-value">  {{ $doctor->location ?? 'N/A' }} </strong>
                            </div>

                            <div>
                                <span class="show-label">Consultation Fee</span>
                                <strong class="appointment-provider-fee">  ৳ {{ number_format($doctor->consultation_fee ?? 0, 2) }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="appointment-provider-empty">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Doctor information is no longer available.</span>
                </div>
            @endif
            {{-- SERVICE INFORMATION --}}
        @else
            @if ($service)
                <div class="appointment-provider-profile">
                    <div class="appointment-provider-image">
                        <img src="{{ asset($service->image ?: 'uploads/images/default.jpg') }}"
                            alt="{{ $service->title }}">
                    </div>

                    <div class="appointment-provider-details">
                        <h3 class="appointment-provider-name"> {{ $service->title }} </h3>

                        <span class="appointment-provider-tag service-tag">
                            <i class="fas fa-notes-medical mr-1"></i>
                            Hospital Service
                        </span>

                        <div class="appointment-provider-info-grid">

                            <div>
                                <span class="show-label">Service Price</span>
                                <strong class="appointment-provider-fee">৳ {{ number_format($service->price ?? 0, 2) }}</strong>
                            </div>

                            <div>
                                <span class="show-label">Service Category</span>
                                <strong class="show-value">Medical Service</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="appointment-provider-description">
                    <span class="show-label">Service Description</span>
                    <p>{{ $service->description ?: 'No description available.' }}  </p>
                </div>

                @if (!empty($instructions))
                    <div class="appointment-provider-instructions">
                        <span class="show-label">
                            <i class="fas fa-clipboard-list mr-1"></i>
                            Patient Instructions
                        </span>

                        <ul>
                            @foreach ($instructions as $instruction)
                                <li>{{ $instruction }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @else
                <div class="appointment-provider-empty">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Service information is no longer available.</span>
                </div>
            @endif
        @endif
    </div>
</div>
