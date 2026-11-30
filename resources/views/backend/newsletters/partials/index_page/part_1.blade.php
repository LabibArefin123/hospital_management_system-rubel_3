<div class="newsletter-overview">
    <div class="newsletter-overview-card">
        <div class="overview-icon">
            <i class="fas fa-user-check"></i>
        </div>

        <div class="overview-details">
            <span>Total Subscribers</span>
            <h3>{{ $newsletters->total() }}</h3>
            <small>Registered newsletter emails</small>
        </div>
    </div>

    <div class="newsletter-overview-card">
        <div class="overview-icon overview-icon-blue">
            <i class="fas fa-globe"></i>
        </div>

        <div class="overview-details">
            <span>Current Page</span>
            <h3>{{ $newsletters->count() }}</h3>
            <small>Subscribers displayed</small>
        </div>
    </div>

    <div class="newsletter-overview-card">
        <div class="overview-icon overview-icon-purple">
            <i class="fas fa-envelope"></i>
        </div>

        <div class="overview-details">
            <span>Subscription Records</span>
            <h3>{{ $newsletters->total() }}</h3>
            <small>Total stored records</small>
        </div>
    </div>
</div>
