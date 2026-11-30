<div class="doctor-page-header">
    <div class="doctor-page-header-content">
        <div class="doctor-page-header-icon"><i class="fas fa-user-md"></i></div>
        <div>
            <h3 class="doctor-page-header-title">Doctor Profile</h3>
            <p class="doctor-page-header-subtitle">View and manage doctor professional information</p>
        </div>
    </div>
    <div class="doctor-page-header-actions">
        <a href="{{ route('doctors.index') }}" class="doctor-page-header-btn doctor-page-header-btn-back"><i
                class="fas fa-arrow-left"></i>Back</a>
        <a href="{{ route('doctors.edit', $doctor->id) }}" class="doctor-page-header-btn doctor-page-header-btn-edit"><i
                class="fas fa-edit"></i>Edit</a>
    </div>
</div>
