 <div class="newsletter-page-header">
     <div class="newsletter-header-content">
         <div class="newsletter-header-icon">
             <i class="fas fa-envelope-open-text"></i>
         </div>

         <div class="newsletter-header-text">
             <h1>Newsletter Subscribers</h1>
             <p>Manage your newsletter subscribers and monitor subscription activity.</p>

             <div class="newsletter-breadcrumb">
                 <span><i class="fas fa-home"></i> Dashboard</span>
                 <i class="fas fa-chevron-right"></i>
                 <span>Newsletter Management</span>
                 <i class="fas fa-chevron-right"></i>
                 <strong>Subscribers</strong>
             </div>
         </div>
     </div>

     <div class="newsletter-header-actions">
         <div class="newsletter-header-stat">
             <span class="stat-icon">
                 <i class="fas fa-users"></i>
             </span>

             <div>
                 <small>Total Subscribers</small>
                 <h3>{{ $newsletters->total() }}</h3>
             </div>
         </div>
     </div>
 </div>
