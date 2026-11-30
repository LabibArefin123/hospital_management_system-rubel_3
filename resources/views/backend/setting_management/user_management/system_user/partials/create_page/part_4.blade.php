   <div class="system-user-form-section system-user-security-section">
       <div class="system-user-section-header">
           <div class="system-user-section-icon">
               <i class="fas fa-lock"></i>
           </div>
           <div>
               <h3>Account Security</h3>
               <p>Create a secure password for this account.</p>
           </div>
       </div>

       <div class="row">
           <div class="form-group col-md-6">
               <label for="password">
                   Password
                   <span class="text-danger">*</span>
               </label>

               <div class="system-user-password-wrapper">
                   <i class="fas fa-key"></i>
                   <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                       name="password" autocomplete="new-password" placeholder="Enter password">

                   <button type="button" class="system-user-password-toggle" data-target="password"
                       aria-label="Show password">
                       <i class="fas fa-eye"></i>
                   </button>
               </div>

               @error('password')
                   <div class="invalid-feedback d-block">{{ $message }}</div>
               @enderror
           </div>

           <div class="form-group col-md-6">
               <label for="password_confirmation">
                   Confirm Password
                   <span class="text-danger">*</span>
               </label>

               <div class="system-user-password-wrapper">
                   <i class="fas fa-lock"></i>
                   <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                       id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                       placeholder="Confirm password">

                   <button type="button" class="system-user-password-toggle" data-target="password_confirmation"
                       aria-label="Show password">
                       <i class="fas fa-eye"></i>
                   </button>
               </div>

               @error('password_confirmation')
                   <div class="invalid-feedback d-block">{{ $message }}</div>
               @enderror
           </div>
       </div>

       <div class="system-user-password-hint">
           <i class="fas fa-shield-alt"></i>
           <span>Use a strong password that contains a combination of letters, numbers and special
               characters.</span>
       </div>
   </div>
