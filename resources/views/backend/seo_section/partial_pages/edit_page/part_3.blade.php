 <div class="seo-form-section">
     <div class="seo-form-section-heading">
         <i class="fas fa-share-alt"></i>
         Social Media Metadata
     </div>

     <div class="seo-form-group">
         <label class="seo-form-label">
             <i class="fas fa-share-square"></i>
             Open Graph Title
         </label>

         <input type="text" name="og_title" id="og_title"
             class="seo-form-control @error('og_title') is-invalid @enderror" placeholder="Enter social sharing title"
             value="{{ old('og_title', $seo?->og_title) }}">

         @error('og_title')
             <span class="text-danger small">{{ $message }}</span>
         @enderror

         <small class="seo-form-help">
             Title displayed when your website is shared on social media.
         </small>
     </div>

     <div class="seo-form-group">
         <label class="seo-form-label">
             <i class="fas fa-align-left"></i>
             Open Graph Description
         </label>

         <textarea name="og_description" id="og_description"
             class="seo-form-control @error('og_description') is-invalid @enderror" rows="4"
             placeholder="Enter social sharing description...">{{ old('og_description', $seo?->og_description) }}</textarea>

         @error('og_description')
             <span class="text-danger small">{{ $message }}</span>
         @enderror
     </div>
 </div>
