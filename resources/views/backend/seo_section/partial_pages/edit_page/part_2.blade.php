 <div class="seo-form-section-heading">
     <i class="fas fa-globe"></i>
     Search Engine Metadata
 </div>

 {{-- META TITLE --}}
 <div class="seo-form-group">
     <label class="seo-form-label">
         <i class="fas fa-heading"></i>
         Meta Title
     </label>

     <input type="text" name="meta_title" id="meta_title"
         class="seo-form-control @error('meta_title') is-invalid @enderror" placeholder="Enter website meta title"
         value="{{ old('meta_title', $seo?->meta_title) }}">

     @error('meta_title')
         <span class="text-danger small">{{ $message }}</span>
     @enderror

     <small class="seo-form-help"> Recommended: 50–60 characters.</small>
     <div class="seo-character-count">
         <span id="titleCount">0</span>/60 characters
     </div>
 </div>

 {{-- META DESCRIPTION --}}
 <div class="seo-form-group">
     <label class="seo-form-label">
         <i class="fas fa-align-left"></i>
         Meta Description
     </label>

     <textarea name="meta_description" id="meta_description"
         class="seo-form-control @error('meta_description') is-invalid @enderror" rows="5"
         placeholder="Write your website meta description...">{{ old('meta_description', $seo?->meta_description) }}</textarea>

     @error('meta_description')
         <span class="text-danger small">{{ $message }}</span>
     @enderror

     <small class="seo-form-help">
         Recommended: approximately 150–160 characters.
     </small>

     <div class="seo-character-count">
         <span id="descriptionCount">0</span>/160 characters
     </div>
 </div>

 {{-- META KEYWORDS --}}
 <div class="seo-form-group">
     <label class="seo-form-label">
         <i class="fas fa-tags"></i>
         Meta Keywords
     </label>

     <input type="text" name="meta_keywords" id="meta_keywords"
         class="seo-form-control @error('meta_keywords') is-invalid @enderror"
         placeholder="Laravel, PHP, Web Development..." value="{{ old('meta_keywords', $seo?->meta_keywords) }}">

     @error('meta_keywords')
         <span class="text-danger small">{{ $message }}</span>
     @enderror

     <small class="seo-form-help"> Separate keywords using commas.</small>
 </div>
