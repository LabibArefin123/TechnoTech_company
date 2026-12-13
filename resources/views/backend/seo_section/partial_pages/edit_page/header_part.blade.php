  <div class="seo-content-header seo-edit-header">

      <div class="seo-header-left">

          <div class="seo-header-icon">
              <i class="fas fa-sliders-h"></i>
          </div>

          <div class="seo-header-content">

              <h3 class="seo-header-title">
                  Edit SEO Settings
              </h3>

              <p class="seo-header-description">
                  Configure your website's metadata and social sharing information.
              </p>

              <div class="seo-breadcrumb">
                  <a href="{{ url('/admin') }}">Dashboard</a>
                  <i class="fas fa-chevron-right"></i>

                  <a href="{{ route('seo.index') }}">SEO Settings</a>
                  <i class="fas fa-chevron-right"></i>

                  <span>Edit Settings</span>
              </div>

          </div>

      </div>

      <div class="seo-header-actions">

          <span class="seo-header-status">
              <i class="fas fa-circle"></i>
              Editing Mode
          </span>

          <a href="{{ route('seo.index') }}" class="seo-edit-back">
              <i class="fas fa-arrow-left"></i>
              Back to SEO
          </a>

      </div>

  </div>
