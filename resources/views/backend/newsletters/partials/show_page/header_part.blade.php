 <div class="newsletter-show-header">
     <div class="newsletter-show-header-content">
         <div class="newsletter-show-header-icon">
             <i class="fas fa-envelope-open-text"></i>
         </div>

         <div class="newsletter-show-header-text">
             <h1>Subscriber Details</h1>
             <p> View newsletter subscriber information and subscription history. </p>
             <div class="newsletter-show-breadcrumb">
                 <span><i class="fas fa-home"></i> Dashboard</span>
                 <i class="fas fa-chevron-right"></i>
                 <span>Newsletter Management</span>
                 <i class="fas fa-chevron-right"></i>
                 <a href="{{ route('newsletters.index') }}">Subscribers</a>
                 <i class="fas fa-chevron-right"></i>
                 <strong>Details</strong>
             </div>
         </div>
     </div>

     <div class="newsletter-show-header-actions">
         <a href="{{ route('newsletters.index') }}" class="newsletter-back-btn">
             <i class="fas fa-arrow-left"></i>
             <span>Back to Subscribers</span>
         </a>
     </div>
 </div>
