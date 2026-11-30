   <div class="system-user-form-section">
       <div class="system-user-section-header">
           <div class="system-user-section-icon">
               <i class="fas fa-user"></i>
           </div>
           <div>
               <h3>Personal Information</h3>
               <p>Update the user's basic identification details.</p>
           </div>
       </div>

       <div class="row">
           <div class="form-group col-md-6">
               <label for="name">
                   Full Name
                   <span class="text-danger">*</span>
               </label>

               <div class="system-user-input-wrapper">
                   <i class="fas fa-user"></i>
                   <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                       name="name" value="{{ old('name', $user->name) }}" autocomplete="name"
                       placeholder="Enter full name">
               </div>

               @error('name')
                   <div class="invalid-feedback d-block">{{ $message }}</div>
               @enderror
           </div>

           <div class="form-group col-md-6">
               <label for="email">
                   Email Address
                   <span class="text-danger">*</span>
               </label>

               <div class="system-user-input-wrapper">
                   <i class="fas fa-envelope"></i>
                   <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                       name="email" value="{{ old('email', $user->email) }}" autocomplete="email"
                       placeholder="Enter email address">
               </div>

               @error('email')
                   <div class="invalid-feedback d-block">{{ $message }}</div>
               @enderror
           </div>
       </div>
   </div>
