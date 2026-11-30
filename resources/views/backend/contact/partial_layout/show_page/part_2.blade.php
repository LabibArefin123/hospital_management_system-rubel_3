<div class="card-body">
    <div class="row">
        <div class="col-md-6">
            <div class="contact-detail-group">
                <label class="contact-detail-label"> Name</label>
                <div class="contact-detail-value">
                    <i class="fas fa-user"></i>
                    {{ $contact->name }}
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="contact-detail-group">
                <label class="contact-detail-label">Email Address</label>
                <div class="contact-detail-value {{ !$contact->email ? 'muted' : '' }}">
                    <i class="fas fa-envelope"></i>
                    {{ $contact->email ?? 'N/A' }}
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="contact-detail-group">
                <label class="contact-detail-label">Phone Number</label>
                <div class="contact-detail-value {{ !$contact->phone ? 'muted' : '' }}">
                    <i class="fas fa-phone-alt"></i>
                    {{ $contact->phone ?? 'N/A' }}
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="contact-detail-group">
                <label class="contact-detail-label">Department</label>
                <div class="contact-detail-value {{ !$contact->department ? 'muted' : '' }}">
                    <i class="fas fa-building"></i>
                    {{ $contact->department ?? 'N/A' }}
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="contact-detail-group">
                <label class="contact-detail-label">Service</label>
                <div class="contact-detail-value {{ !$contact->service ? 'muted' : '' }}">
                    <i class="fas fa-concierge-bell"></i>
                    {{ $contact->service ?? 'N/A' }}
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="contact-detail-group">
                <label class="contact-detail-label">Submitted At</label>
                <div class="contact-detail-value">
                    <i class="far fa-calendar-alt"></i>
                    {{ $contact->created_at ? $contact->created_at->format('d M Y, h:i A') : 'N/A' }}
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="contact-message-section">
                <label class="contact-message-label">Patient Message</label>
                <textarea class="form-control contact-message-box" rows="7" readonly>{{ $contact->message ?? 'No Message Available' }}</textarea>
            </div>
        </div>
    </div>
</div>
