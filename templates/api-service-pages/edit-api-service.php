<?php require_once(__DIR__ . '/../../src/Controllers/ApiServiceController.php'); ?>

<?php require_once(__DIR__ . '/../includes/header.php'); ?>

<?php
$api_service_controller = new ApiServiceController();
$api_id = filter_var($api_id ?? null, FILTER_VALIDATE_INT);
$found_api = $api_service_controller->find_by_id($api_id);

if (!isset($found_api[0])) {
    redirect('/api-service/manage');
} else {
    $found_api = $found_api[0];
}

?>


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
            <h1 class="h4 page-title mb-1">Edit API Service</h1>
            <p class="text-muted small mb-0">Configure an endpoint to monitor uptime, response code, and latency thresholds</p>
        </div>
        <a href="/api-service/manage" class="btn-back-link">
            <i class="bi bi-arrow-left"></i>
            Back to Services
        </a>
    </div>

    <!-- Main Form Card -->
    <div class="service-form-card">
        <form action="/process/api-service/edit" method="POST">

            <?= CSRF::csrfField() ?>
            <input type="hidden" name="api_id" value="<?= $api_id ?>">
            <div class="service-form-body">

                <!-- Section 1: Service Identity -->
                <div class="section-heading">Service Details</div>
                <div class="row g-4 mb-4">
                    <div class="col-12 col-md-12">
                        <label for="service-name" class="form-label">Service Name <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control"
                            id="service-name"
                            name="name"
                            value="<?= $found_api['name'] ?>"
                            placeholder="e.g., Payment Gateway API"
                            required>
                        <div class="field-hint">A clear display name shown on the dashboard.</div>
                    </div>

                    <div class="col-12 col-md-12">
                        <label for="service-url" class="form-label">Endpoint URL <span class="text-danger">*</span></label>
                        <input
                            style="height:74px;"
                            type="text"
                            class="form-control"
                            id="service-url"
                            name="url"
                            value="<?= $found_api['url'] ?>"
                            placeholder="https://api.example.com/health"
                            required 
                            />
                        <div class="field-hint">Full HTTP or HTTPS URL probed by the monitor.</div>
                    </div>

                    <div class="col-12">
                        <label for="service-description" class="form-label">Description</label>
                        <textarea
                            class="form-control"
                            id="service-description"
                            name="description"
                            rows="2"
                            placeholder="Optional notes about this service, environment, or owner..."><?= $found_api['description'] ?></textarea>
                    </div>
                </div>

                <!-- Section 2: Request & Threshold Settings -->
                <div class="section-heading">Monitoring & Thresholds</div>
                <div class="row g-4">
                    <div class="col-12 col-sm-6 col-lg-4">
                        <label for="http-method" class="form-label">HTTP Method <span class="text-danger">*</span></label>
                        <select class="form-select" id="http-method" name="http_method" required>
                            <option value="" selected disabled>Select method</option>
                            <option <?php if ($found_api['http_method'] == "GET") {
                                        echo 'selected';
                                    } ?> value="GET">GET</option>
                            <option <?php if ($found_api['http_method'] == "HEAD") {
                                        echo 'selected';
                                    } ?> value="HEAD">HEAD</option>
                        </select>
                        <div class="field-hint">Request verb used during health checks.</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label for="expected-http-code" class="form-label">Expected HTTP Code <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            min="100"
                            max="999"
                            class="form-control"
                            id="expected-http-code"
                            name="expected_http_code"
                            value="<?= $found_api['expected_http_code'] ?>"
                            placeholder="200"
                            required>
                        <div class="field-hint">Status code treated as healthy (100–999).</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label for="check-interval" class="form-label">Check Interval (seconds) <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            min="30"
                            class="form-control"
                            id="check-interval"
                            name="check_interval_seconds"
                            value="<?= $found_api['check_interval_seconds'] ?>"
                            placeholder="60"
                            required>
                        <div class="field-hint">Minimum 30 seconds between checks.</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-6">
                        <label for="timeout-seconds" class="form-label">Timeout (seconds) <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            min="120"
                            class="form-control"
                            id="timeout-seconds"
                            name="timeout_seconds"
                            value="<?= $found_api['timeout_seconds'] ?>"
                            placeholder="120"
                            required>
                        <div class="field-hint">Max wait time before marking request timed out (min 120s).</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-6">
                        <label for="warning-threshold" class="form-label">Warning Threshold (ms) <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            min="60"
                            class="form-control"
                            id="warning-threshold"
                            name="warning_threshold_ms"
                            value="<?= $found_api['warning_threshold_ms'] ?>"
                            placeholder="500"
                            required>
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
                            value="<?= $found_api['value_exists'] ?>"
                            placeholder="current.temperature, current.interval, timezone"
                            >

                        <div class="field-hint">Check for value in returned response.</div>
                    </div>
                    <!-- optional field checker ends here -->

                </div>

            </div>

            <!-- Form Actions -->
            <div class="form-footer-bar">
                <button type="submit" class="btn btn-success btn-save-modern">
                    Save API Service
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once(__DIR__ . '/../includes/footer.php'); ?>