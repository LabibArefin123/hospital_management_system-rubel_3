<div class="system-user-show-section">
    <div class="system-user-section-header">
        <div class="system-user-section-icon">
            <i class="fas fa-phone-alt"></i>
        </div>
        <div>
            <h3>Contact Information</h3>
            <p>Primary and secondary contact numbers.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="system-user-detail-item">
                <span class="system-user-detail-label">
                    <i class="fas fa-phone"></i>
                    Phone
                </span>
                <span class="system-user-detail-value">
                    {{ $user->phone ?? 'Not Provided' }}
                </span>
            </div>
        </div>

        <div class="col-md-6">
            <div class="system-user-detail-item">
                <span class="system-user-detail-label">
                    <i class="fas fa-mobile-alt"></i>
                    Phone 2
                </span>
                <span class="system-user-detail-value">
                    {{ $user->phone_2 ?? 'Not Provided' }}
                </span>
            </div>
        </div>
    </div>
</div>
