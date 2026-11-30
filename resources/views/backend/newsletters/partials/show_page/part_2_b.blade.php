<div class="newsletter-summary-card">
    <div class="newsletter-summary-icon">
        <i class="fas fa-paper-plane"></i>
    </div>

    <h3>Newsletter Subscription</h3>

    <p>
        This email address is registered in your newsletter subscriber
        database. You can manage this subscription from the subscribers
        listing page.
    </p>

    <div class="newsletter-summary-info">
        <div>
            <i class="fas fa-check-circle"></i>
            Subscription record available
        </div>

        <div>
            <i class="fas fa-clock"></i>
            Registered
            {{ $newsletter->created_at?->diffForHumans() ?? 'Date unavailable' }}
        </div>
    </div>
</div>
