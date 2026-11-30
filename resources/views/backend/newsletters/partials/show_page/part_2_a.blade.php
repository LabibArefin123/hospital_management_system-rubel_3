 <div class="newsletter-show-card">
     <div class="newsletter-show-card-header">
         <div class="newsletter-show-card-title">
             <span class="newsletter-show-title-icon">
                 <i class="fas fa-address-card"></i>
             </span>

             <div>
                 <h3>Subscriber Information</h3>
                 <p>Personal subscription record details</p>
             </div>
         </div>

         <span class="newsletter-record-badge">
             <i class="fas fa-shield-alt"></i>
             Subscriber Record
         </span>
     </div>

     <div class="newsletter-show-card-body">
         {{-- Email --}}
         <div class="newsletter-detail-item newsletter-email-detail">
             <div class="newsletter-detail-icon">
                 <i class="fas fa-envelope"></i>
             </div>

             <div class="newsletter-detail-content">
                 <label>Email Address</label>
                 <div class="newsletter-detail-value"> {{ $newsletter->email }} </div>
                 <small>Registered newsletter email address</small>
             </div>
         </div>

         {{-- Domain --}}
         <div class="newsletter-detail-item">
             <div class="newsletter-detail-icon domain-detail-icon">
                 <i class="fas fa-globe"></i>
             </div>

             <div class="newsletter-detail-content">
                 <label>Email Domain</label>
                 <div class="newsletter-detail-value">{{ $newsletter->domain ?: 'N/A' }}</div>
                 <small>Domain associated with the email address</small>
             </div>
         </div>

         {{-- Subscription Date --}}
         <div class="newsletter-detail-item">
             <div class="newsletter-detail-icon date-detail-icon">
                 <i class="fas fa-calendar-alt"></i>
             </div>

             <div class="newsletter-detail-content">
                 <label>Subscribed At</label>
                 <div class="newsletter-detail-value"> {{ $newsletter->created_at?->format('d F Y') ?? 'N/A' }} </div>
                 <small> {{ $newsletter->created_at?->format('h:i:s A') ?? '' }} </small>
             </div>
         </div>

         {{-- Record ID --}}
         <div class="newsletter-detail-item">
             <div class="newsletter-detail-icon id-detail-icon">
                 <i class="fas fa-fingerprint"></i>
             </div>

             <div class="newsletter-detail-content">
                 <label>Subscriber ID</label>
                 <div class="newsletter-detail-value">#{{ $newsletter->id }} </div>
                 <small>Unique subscription record identifier</small>
             </div>
         </div>
     </div>
 </div>
