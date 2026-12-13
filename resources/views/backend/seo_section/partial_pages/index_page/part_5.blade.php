 <div class="seo-preview-section">
     <div class="seo-preview-heading">
         <i class="fab fa-google"></i>
         Search Engine Preview
     </div>

     <div class="seo-google-preview">
         <div class="seo-google-url">{{ config('app.url') }}</div>
         <div class="seo-google-title">{{ $seo?->meta_title ?: 'Your Website Title' }}</div>

         <p class="seo-google-description">
             {{ $seo?->meta_description ?: 'Your website description will appear here.' }}
         </p>
     </div>

     <p class="seo-preview-note">
         <i class="fas fa-info-circle mr-1"></i>
         Illustrative preview. Actual search results may vary.
     </p>
 </div>
