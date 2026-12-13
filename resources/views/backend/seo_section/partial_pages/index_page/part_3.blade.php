 <div class="seo-info-item seo-info-full">
     <div class="seo-info-label">
         <i class="fas fa-align-left"></i>
         Meta Description
     </div>

     <p class="seo-info-value {{ empty($seo?->meta_description) ? 'seo-empty-value' : '' }}">
         {{ $seo?->meta_description ?: 'Not Set' }}
     </p>

     @if ($seo?->meta_description)
         <button type="button" class="seo-copy-btn" data-copy="{{ $seo->meta_description }}">
             <i class="far fa-copy"></i> Copy
         </button>
     @endif
 </div>
