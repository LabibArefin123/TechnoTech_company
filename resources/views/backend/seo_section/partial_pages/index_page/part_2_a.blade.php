 <div class="seo-info-item">
     <div class="seo-info-label">
         <i class="fas fa-heading"></i>
         Meta Title
     </div>

     <p class="seo-info-value {{ empty($seo?->meta_title) ? 'seo-empty-value' : '' }}">
         {{ $seo?->meta_title ?: 'Not Set' }}
     </p>

     @if ($seo?->meta_title)
         <button type="button" class="seo-copy-btn" data-copy="{{ $seo->meta_title }}">
             <i class="far fa-copy"></i> Copy
         </button>
     @endif
 </div>
