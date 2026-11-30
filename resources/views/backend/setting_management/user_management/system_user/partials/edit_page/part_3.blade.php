 <div class="system-user-form-section">
     <div class="system-user-section-header">
         <div class="system-user-section-icon">
             <i class="fas fa-phone-alt"></i>
         </div>
         <div>
             <h3>Contact Information</h3>
             <p>Update the user's primary and secondary contact numbers.</p>
         </div>
     </div>

     <div class="row">
         <div class="form-group col-md-6">
             <label for="phone">
                 Phone
                 <span class="text-danger">*</span>
             </label>

             <div class="system-user-input-wrapper">
                 <i class="fas fa-phone"></i>
                 <input type="text" class="form-control global-mobile-input @error('phone') is-invalid @enderror"
                     id="phone" name="phone" value="{{ old('phone', $user->phone) }}" autocomplete="tel"
                     placeholder="Enter primary phone number">
             </div>

             @error('phone')
                 <div class="invalid-feedback d-block">{{ $message }}</div>
             @enderror
         </div>

         <div class="form-group col-md-6">
             <label for="phone_2">
                 Phone 2
                 <span class="text-danger">*</span>
             </label>

             <div class="system-user-input-wrapper">
                 <i class="fas fa-mobile-alt"></i>
                 <input type="text" class="form-control global-mobile-input @error('phone_2') is-invalid @enderror"
                     id="phone_2" name="phone_2" value="{{ old('phone_2', $user->phone_2) }}" autocomplete="tel"
                     placeholder="Enter secondary phone number">
             </div>

             @error('phone_2')
                 <div class="invalid-feedback d-block">{{ $message }}</div>
             @enderror
         </div>
     </div>
 </div>
