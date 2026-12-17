<div id="problemModal" class="problem-modal">

    <div class="problem-modal-content">

        {{-- Modal Header --}}
        <div class="problem-modal-header">

            <div class="problem-modal-heading">

                <div class="problem-header-icon">
                    <i data-lucide="message-square-warning"></i>
                </div>

                <div>
                    <span class="problem-eyebrow">TECHNICAL SUPPORT CENTER</span>
                    <h4>Report a System Problem</h4>
                    <p>Help us understand and resolve your technical issue.</p>
                </div>

            </div>

            <button type="button" class="close-btn" id="closeModalBtn" aria-label="Close modal">
                <i data-lucide="x"></i>
            </button>

        </div>

        {{-- Modal Body --}}
        <form method="POST" action="{{ route('system_problem.store') }}" enctype="multipart/form-data"
            id="problemReportForm">

            @csrf

            <div class="problem-modal-body">

                <div class="row g-4">

                    {{-- LEFT: Problem Information --}}
                    <div class="col-lg-4">

                        <div class="problem-section-heading">
                            <i data-lucide="clipboard-list"></i>
                            <span>Problem Information</span>
                        </div>

                        {{-- Progress Circle --}}
                        <div class="progress-circle-box">

                            <svg class="progress-ring" width="120" height="120" viewBox="0 0 120 120">

                                <circle class="bg" cx="60" cy="60" r="50" />

                                <circle class="progress" cx="60" cy="60" r="50" />

                            </svg>

                            <div class="progress-text" id="progressText">0%</div>

                        </div>

                        <div class="progress-caption">
                            Attachment Preparation
                        </div>

                        {{-- Problem Title --}}
                        <div class="problem-form-group">

                            <label for="problemTitle">
                                Problem Title <span>*</span>
                            </label>

                            <div class="problem-input-wrapper">

                                <i data-lucide="heading"></i>

                                <input type="text" id="problemTitle" name="problem_title" class="form-control"
                                    placeholder="Enter problem title" required>

                            </div>

                        </div>

                        {{-- Description --}}
                        <div class="problem-form-group">

                            <label for="problemDescription">
                                Description <span>*</span>
                            </label>

                            <div class="problem-textarea-wrapper">

                                <textarea id="problemDescription" name="problem_description" class="form-control" rows="4"
                                    placeholder="Describe the issue and how it occurred..." required></textarea>

                            </div>

                        </div>

                        {{-- Priority --}}
                        <div class="problem-form-group">

                            <label for="problemPriority">
                                Priority Level
                            </label>

                            <div class="problem-input-wrapper">

                                <i data-lucide="flag"></i>

                                <select name="status" id="problemPriority" class="form-control">
                                    <option value="low">Low Priority</option>
                                    <option value="medium" selected>Medium Priority</option>
                                    <option value="high">High Priority</option>
                                    <option value="critical">Critical Priority</option>
                                </select>

                            </div>

                        </div>

                        {{-- Attachment Tabs --}}
                        <div class="problem-attachment-section">

                            <div class="problem-section-heading">
                                <i data-lucide="paperclip"></i>
                                <span>Attachments</span>
                            </div>

                            <ul class="nav nav-tabs problem-tabs">

                                <li class="nav-item">
                                    <button class="nav-link active" type="button" data-bs-toggle="tab"
                                        data-bs-target="#singleTab">
                                        Single
                                    </button>
                                </li>

                                <li class="nav-item">
                                    <button class="nav-link" type="button" data-bs-toggle="tab"
                                        data-bs-target="#imageTab">
                                        Images
                                    </button>
                                </li>

                                <li class="nav-item">
                                    <button class="nav-link" type="button" data-bs-toggle="tab"
                                        data-bs-target="#fileTab">
                                        PDFs
                                    </button>
                                </li>

                            </ul>

                            <div class="tab-content problem-tab-content">

                                <div class="tab-pane fade show active" id="singleTab">

                                    <label class="problem-upload-label">
                                        <i data-lucide="upload-cloud"></i>
                                        <span>Select a file</span>
                                        <small>Upload a single attachment</small>

                                        <input type="file" name="problem_file" class="file-input">
                                    </label>

                                </div>

                                <div class="tab-pane fade" id="imageTab">

                                    <label class="problem-upload-label">
                                        <i data-lucide="images"></i>
                                        <span>Select images</span>
                                        <small>Upload multiple images</small>

                                        <input type="file" name="multiple_images[]" class="file-input"
                                            accept="image/*" multiple>
                                    </label>

                                </div>

                                <div class="tab-pane fade" id="fileTab">

                                    <label class="problem-upload-label">
                                        <i data-lucide="file-pdf"></i>
                                        <span>Select PDF files</span>
                                        <small>Upload multiple PDF documents</small>

                                        <input type="file" name="multiple_pdfs[]" class="file-input"
                                            accept=".pdf,application/pdf" multiple>
                                    </label>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- MIDDLE: Upload Preview --}}
                    <div class="col-lg-3">

                        <div class="problem-section-heading">
                            <i data-lucide="folder-open"></i>
                            <span>Upload Progress</span>
                        </div>

                        <div class="upload-progress-card">

                            <div class="upload-progress-top">
                                <span>File Preparation</span>
                                <strong id="progressPercentage">0%</strong>
                            </div>

                            <div class="progress problem-progress-bar">
                                <div class="progress-bar" id="progressBar" style="width: 0%"></div>
                            </div>

                            <p id="progressMessage">
                                Waiting for file selection...
                            </p>

                        </div>

                        <div class="preview-box">

                            <div class="preview-heading">
                                <i data-lucide="files"></i>
                                <h6>Selected Files</h6>
                            </div>

                            <div id="previewArea" class="preview-area">

                                <div class="preview-empty">
                                    <i data-lucide="file-plus-2"></i>
                                    <span>No files selected yet</span>
                                </div>

                            </div>

                        </div>

                        <div class="upload-info-card">

                            <i data-lucide="info"></i>

                            <p>
                                Selected attachments will appear here.
                                Please verify your files before submitting.
                            </p>

                        </div>

                    </div>

                    {{-- RIGHT: PDF Viewer --}}
                    <div class="col-lg-5">

                        <div class="problem-section-heading">
                            <i data-lucide="file-search"></i>
                            <span>Document Preview</span>
                        </div>

                        <div class="pdf-viewer">

                            <div class="pdf-viewer-placeholder" id="pdfPlaceholder">

                                <div class="pdf-placeholder-icon">
                                    <i data-lucide="file-pdf"></i>
                                </div>

                                <h6>Document Preview</h6>

                                <p>
                                    Select a PDF attachment to preview
                                    its contents here.
                                </p>

                            </div>

                            <iframe id="pdfViewer" src="about:blank" title="PDF document preview"
                                style="display: none;"></iframe>

                        </div>

                        <div class="pdf-viewer-footer">
                            <i data-lucide="shield-check"></i>
                            <span>Attachments are submitted securely.</span>
                        </div>

                    </div>

                </div>

            </div>

            {{-- Modal Footer --}}
            <div class="problem-modal-footer">

                <div class="problem-footer-note">
                    <i data-lucide="info"></i>
                    <span>Please provide accurate information to help us resolve the issue.</span>
                </div>

                <div class="problem-footer-actions">

                    <button type="button" class="problem-cancel-btn" id="cancelProblemBtn">
                        Cancel
                    </button>

                    <button type="submit" class="problem-submit-btn" id="submitProblemBtn">
                        <i data-lucide="send"></i>
                        <span>Submit Problem Report</span>
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>
