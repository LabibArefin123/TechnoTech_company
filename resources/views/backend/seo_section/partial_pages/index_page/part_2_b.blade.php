<div class="seo-info-item">
    <div class="seo-info-label">
        <i class="fas fa-tags"></i>
        Meta Keywords
    </div>

    <p class="seo-info-value {{ empty($seo?->meta_keywords) ? 'seo-empty-value' : '' }}">
        {{ $seo?->meta_keywords ?: 'Not Set' }}
    </p>

    @if ($seo?->meta_keywords)
        <button type="button" class="seo-copy-btn" data-copy="{{ $seo->meta_keywords }}">
            <i class="far fa-copy"></i> Copy
        </button>
    @endif
</div>
