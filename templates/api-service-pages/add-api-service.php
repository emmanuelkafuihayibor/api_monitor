<?php require_once(__DIR__ . '/../../src/Controllers/ApiServiceController.php'); ?>

<?php
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

$generalError = $errors['general'] ?? null;
unset($errors['general']);

$oldName = htmlspecialchars((string)($old['name'] ?? ''), ENT_QUOTES, 'UTF-8');
$oldUrl = htmlspecialchars((string)($old['url'] ?? ''), ENT_QUOTES, 'UTF-8');
$oldDescription = htmlspecialchars((string)($old['description'] ?? ''), ENT_QUOTES, 'UTF-8');
$oldMethod = strtoupper(trim((string)($old['http_method'] ?? '')));
$oldExpectedCode = htmlspecialchars((string)($old['expected_http_code'] ?? ''), ENT_QUOTES, 'UTF-8');
$oldCheckInterval = htmlspecialchars((string)($old['check_interval_seconds'] ?? ''), ENT_QUOTES, 'UTF-8');
$oldTimeout = htmlspecialchars((string)($old['timeout_seconds'] ?? ''), ENT_QUOTES, 'UTF-8');
$oldWarningThreshold = htmlspecialchars((string)($old['warning_threshold_ms'] ?? ''), ENT_QUOTES, 'UTF-8');

$value_exists = htmlspecialchars((string)($old['value_exists'] ?? ''), ENT_QUOTES, 'UTF-8');

?>

<?php require_once(__DIR__ . '/../includes/header.php'); ?>

<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #1e293b;
    }

    .form-shell {
        max-width: 1040px;
        margin: 0 auto;
        padding: 2rem 1.5rem 3.5rem;
    }

    .page-title {
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #0f172a;
    }

    .service-form-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 16px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .service-form-body {
        padding: 2rem;
    }

    .section-heading {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #64748b;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #f1f5f9;
    }

    .form-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.4rem;
    }

    .form-control,
    .form-select {
        padding: 0.65rem 0.9rem;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        font-size: 0.925rem;
        color: #0f172a;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.12);
    }

    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: #dc3545;
        background-image: none;
    }

    .form-control.is-invalid:focus,
    .form-select.is-invalid:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.12);
    }

    .field-error {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        margin-top: 0.45rem;
        padding: 0.45rem 0.7rem;
        border-radius: 8px;
        background-color: rgba(220, 53, 69, 0.08);
        border: 1px solid rgba(220, 53, 69, 0.2);
        color: #b02a37;
        font-size: 0.8rem;
        font-weight: 500;
        line-height: 1.35;
    }

    .alert-modern-danger {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        background-color: rgba(220, 53, 69, 0.08);
        border: 1px solid rgba(220, 53, 69, 0.22);
        color: #9b1c2c;
        border-radius: 12px;
        padding: 0.9rem 1rem;
        margin-bottom: 1.5rem;
        font-size: 0.875rem;
    }

    .field-hint {
        font-size: 0.78rem;
        color: #64748b;
        margin-top: 0.3rem;
    }

    .btn-back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #475569;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.5rem 0.9rem;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .btn-back-link:hover {
        background-color: #f8fafc;
        color: #0f172a;
        border-color: #cbd5e1;
    }

    .form-footer-bar {
        background-color: #f8fafc;
        border-top: 1px solid #f1f5f9;
        padding: 1.15rem 2rem;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 0.75rem;
    }

    .btn-save-modern {
        border-radius: 10px;
        padding: 0.6rem 1.35rem;
        font-weight: 600;
        font-size: 0.9rem;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .btn-save-modern:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(25, 135, 84, 0.22);
    }
</style>

<div class="form-shell">
    <!-- Top Header & Back Action -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 page-title mb-1">Add API Service</h1>
            <p class="text-muted small mb-0">Configure an endpoint to monitor uptime, response code, and latency thresholds</p>
        </div>
        <a href="/api-service/manage" class="btn-back-link">
            <i class="bi bi-arrow-left"></i>
            Back to Services
        </a>
    </div>

    <!-- Main Form Card -->
    <div class="service-form-card">
        <form action="/process/api-service/add" method="POST">
            <?= CSRF::csrfField() ?>

            <div class="service-form-body">

                <?php if ($generalError): ?>
                    <div class="alert-modern-danger" role="alert">
                        <i class="bi bi-exclamation-circle-fill mt-0.5"></i>
                        <div><?= htmlspecialchars((string)$generalError, ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                <?php endif; ?>

                <!-- Section 1: Service Identity -->
                <div class="section-heading">Service Details</div>
                <div class="row g-4 mb-4">
                    <div class="col-12 col-md-12">
                        <label for="service-name" class="form-label">Service Name <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                            id="service-name"
                            name="name"
                            value="<?= $oldName ?>"
                            placeholder="e.g., Payment Gateway API"
                            required>
                        <?php if (isset($errors['name'])): ?>
                            <div class="field-error" role="alert">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span><?= htmlspecialchars((string)$errors['name'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="field-hint">A clear display name shown on the dashboard.</div>
                    </div>

                    <div class="col-12 col-md-12">
                        <label for="service-url" class="form-label">Endpoint URL <span class="text-danger">*</span></label>
                        <input
                            style="height:74px;"
                            type="text"
                            class="form-control <?= isset($errors['url']) ? 'is-invalid' : '' ?>"
                            id="service-url"
                            name="url"
                            value="<?= $oldUrl ?>"
                            placeholder="https://api.example.com/health"
                            required>
                        <?php if (isset($errors['url'])): ?>
                            <div class="field-error" role="alert">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span><?= htmlspecialchars((string)$errors['url'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="field-hint">Full HTTP or HTTPS URL probed by the monitor.</div>
                    </div>

                    <div class="col-12">
                        <label for="service-description" class="form-label">Description</label>
                        <textarea
                            class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                            id="service-description"
                            name="description"
                            rows="2"
                            placeholder="Optional notes about this service, environment, or owner..."><?= $oldDescription ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="field-error" role="alert">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span><?= htmlspecialchars((string)$errors['description'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Section 2: Request & Threshold Settings -->
                <div class="section-heading">Monitoring & Thresholds</div>
                <div class="row g-4">
                    <div class="col-12 col-sm-6 col-lg-4">
                        <label for="http-method" class="form-label">HTTP Method <span class="text-danger">*</span></label>
                        <select class="form-select <?= isset($errors['http_method']) ? 'is-invalid' : '' ?>" id="http-method" name="http_method" required>
                            <option value="" <?= $oldMethod === '' ? 'selected' : '' ?> disabled>Select method</option>
                            <option value="GET" <?= $oldMethod === 'GET' ? 'selected' : '' ?>>GET</option>
                            <option value="HEAD" <?= $oldMethod === 'HEAD' ? 'selected' : '' ?>>HEAD</option>
                        </select>
                        <?php if (isset($errors['http_method'])): ?>
                            <div class="field-error" role="alert">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span><?= htmlspecialchars((string)$errors['http_method'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="field-hint">Request verb used during health checks.</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label for="expected-http-code" class="form-label">Expected HTTP Code <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            min="100"
                            max="999"
                            class="form-control <?= isset($errors['expected_http_code']) ? 'is-invalid' : '' ?>"
                            id="expected-http-code"
                            name="expected_http_code"
                            value="<?= $oldExpectedCode ?>"
                            placeholder="200"
                            required>
                        <?php if (isset($errors['expected_http_code'])): ?>
                            <div class="field-error" role="alert">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span><?= htmlspecialchars((string)$errors['expected_http_code'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="field-hint">Status code treated as healthy (100–999).</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label for="check-interval" class="form-label">Check Interval (seconds) <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            min="30"
                            class="form-control <?= isset($errors['check_interval_seconds']) ? 'is-invalid' : '' ?>"
                            id="check-interval"
                            name="check_interval_seconds"
                            value="<?= $oldCheckInterval ?>"
                            placeholder="60"
                            required>
                        <?php if (isset($errors['check_interval_seconds'])): ?>
                            <div class="field-error" role="alert">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span><?= htmlspecialchars((string)$errors['check_interval_seconds'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="field-hint">Minimum 30 seconds between checks.</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-6">
                        <label for="timeout-seconds" class="form-label">Timeout (seconds) <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            min="120"
                            class="form-control <?= isset($errors['timeout_seconds']) ? 'is-invalid' : '' ?>"
                            id="timeout-seconds"
                            name="timeout_seconds"
                            value="<?= $oldTimeout ?>"
                            placeholder="120"
                            required>
                        <?php if (isset($errors['timeout_seconds'])): ?>
                            <div class="field-error" role="alert">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span><?= htmlspecialchars((string)$errors['timeout_seconds'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="field-hint">Max wait time before marking request timed out (min 120s).</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-6">
                        <label for="warning-threshold" class="form-label">Warning Threshold (ms) <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            min="60"
                            class="form-control <?= isset($errors['warning_threshold_ms']) ? 'is-invalid' : '' ?>"
                            id="warning-threshold"
                            name="warning_threshold_ms"
                            value="<?= $oldWarningThreshold ?>"
                            placeholder="500"
                            required>
                        <?php if (isset($errors['warning_threshold_ms'])): ?>
                            <div class="field-error" role="alert">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                <span><?= htmlspecialchars((string)$errors['warning_threshold_ms'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="field-hint">Response time above this marks status as Slow (min 60ms).</div>
                    </div>

                    <!-- optional field checker -->
                    <div class="col-12 col-sm-6 col-lg-12">
                        <label for="value_exists" class="form-label">Value Checker (Optional. separate multiple entries with comma)</label>
                        <input
                            type="text"
                            class="form-control"
                            id="value_exists"
                            name="value_exists"
                            value="<?= $value_exists ?>"
                            placeholder="Current.temperature"
                            >

                        <div class="field-hint">Check for value in returned response.</div>
                    </div>
                    <!-- optional field checker ends here -->
                </div>

            </div>

            <!-- Form Actions -->
            <div class="form-footer-bar">
                <a href="/api-service/manage" class="btn btn-light border px-3" style="border-radius: 10px;">
                    Cancel
                </a>
                <button type="submit" class="btn btn-success btn-save-modern">
                    Save API Service
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once(__DIR__ . '/../includes/footer.php'); ?>