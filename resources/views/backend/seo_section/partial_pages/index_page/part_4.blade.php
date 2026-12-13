<div class="seo-info-item">
    <div class="seo-info-label">
        <i class="fas fa-share-alt"></i>
        Open Graph Title
    </div>

    <p class="seo-info-value {{ empty($seo?->og_title) ? 'seo-empty-value' : '' }}">
        {{ $seo?->og_title ?: 'Not Set' }}
    </p>
</div>

<div class="seo-info-item">
    <div class="seo-info-label">
        <i class="fas fa-share-square"></i>
        Open Graph Description
    </div>

    <p class="seo-info-value {{ empty($seo?->og_description) ? 'seo-empty-value' : '' }}">
        {{ $seo?->og_description ?: 'Not Set' }}
    </p>
</div>
