  <div class="newsletter-show-overview">
      <div class="newsletter-show-overview-card">
          <div class="newsletter-show-overview-icon">
              <i class="fas fa-user-check"></i>
          </div>

          <div>
              <span>Subscriber Status</span>
              <h3>
                  <span class="newsletter-status-badge">
                      <i class="fas fa-check-circle"></i>
                      Subscribed
                  </span>
              </h3>
              <small>Newsletter subscription record</small>
          </div>
      </div>

      <div class="newsletter-show-overview-card">
          <div class="newsletter-show-overview-icon overview-domain-icon">
              <i class="fas fa-globe"></i>
          </div>

          <div>
              <span>Email Domain</span>
              <h3>{{ $newsletter->domain ?: 'N/A' }}</h3>
              <small>Subscriber email domain</small>
          </div>
      </div>

      <div class="newsletter-show-overview-card">
          <div class="newsletter-show-overview-icon overview-date-icon">
              <i class="fas fa-calendar-check"></i>
          </div>

          <div>
              <span>Subscription Date</span>
              <h3> {{ $newsletter->created_at?->format('d M Y') ?? 'N/A' }}</h3>
              <small>Original registration date</small>
          </div>
      </div>
  </div>
