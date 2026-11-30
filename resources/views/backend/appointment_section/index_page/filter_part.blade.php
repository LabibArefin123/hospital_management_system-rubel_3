 <div class="appointment-filter-card">
     <div class="appointment-filter-header">
         <div>
             <h5><i class="fas fa-sliders-h"></i> Appointment Filters</h5>
             <span>Search and filter appointments quickly.</span>
         </div>
         <div class="appointment-filter-indicator">
             <i class="fas fa-filter"></i>
         </div>
     </div>
     <div class="appointment-filter-body">
         <div class="row">
             <div class="col-lg-5 col-md-6 mb-3 mb-md-0">
                 <label class="appointment-filter-label">Search</label>
                 <div class="appointment-search-wrapper">
                     <i class="fas fa-search"></i>
                     <input type="text" id="searchInput" class="form-control appointment-filter-control"
                         placeholder="Search patient, doctor or service...">
                 </div>
             </div>
             <div class="col-lg-3 col-md-3 mb-3 mb-md-0">
                 <label class="appointment-filter-label">Status</label>
                 <select id="statusFilter" class="form-control appointment-filter-control">
                     <option value="">All Status</option>
                     <option value="pending">Pending</option>
                     <option value="confirmed">Confirmed</option>
                     <option value="cancelled">Cancelled</option>
                 </select>
             </div>
             <div class="col-lg-3 col-md-3 mb-3 mb-md-0">
                 <label class="appointment-filter-label">Appointment Type</label>
                 <select id="typeFilter" class="form-control appointment-filter-control">
                     <option value="">All Types</option>
                     <option value="doctor">Doctor Consultation</option>
                     <option value="service">Service Appointment</option>
                 </select>
             </div>
             <div class="col-lg-1 col-md-12 d-flex align-items-end">
                 <button type="button" id="clearAppointmentFilters" class="appointment-clear-btn"
                     title="Clear Filters">
                     <i class="fas fa-redo-alt"></i>
                 </button>
             </div>
         </div>
     </div>
 </div>
