<?php require_once(__DIR__.'/../../src/Controllers/ApiServiceController.php'); ?>

<?php
 $api_service_controller = new ApiServiceController();
 $all_service_dash_stats = $api_service_controller->all_api_services();
 
 $online = $all_service_dash_stats['online'];
 $failed = $all_service_dash_stats['failed'];
 $slow = $all_service_dash_stats['slow'];
 $unknown = $all_service_dash_stats['unknown'];
?>

<?php require_once(__DIR__.'/../includes/header.php'); ?>

<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #1e293b;
    }
    .dashboard-shell {
        max-width: 1440px;
        margin: 0 auto;
        padding: 2rem 1.5rem 3.5rem;
    }
    .page-title {
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #0f172a;
    }
    .kpi-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 14px;
        padding: 1.25rem 1.35rem;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
        height: 100%;
    }
    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.07);
    }
    .kpi-label {
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #64748b;
    }
    .kpi-value {
        font-size: 2.25rem;
        font-weight: 700;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
        color: #0f172a;
    }
    .kpi-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .service-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.07);
        border-top-width: 4px;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
    }
    .service-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.08);
    }
    .service-card-header {
        padding: 1rem 1.25rem 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .service-name {
        font-weight: 600;
        font-size: 1rem;
        color: #0f172a;
        margin: 0;
        word-break: break-word;
    }
    .status-pill {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 0.28rem 0.65rem;
        border-radius: 999px;
        white-space: nowrap;
    }
    .metric-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .metric-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding: 0.55rem 0;
        border-bottom: 1px dashed #e2e8f0;
        font-size: 0.875rem;
    }
    .metric-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .metric-key {
        color: #64748b;
        font-weight: 500;
    }
    .metric-val {
        color: #0f172a;
        font-weight: 600;
        text-align: right;
        font-variant-numeric: tabular-nums;
    }
    .metric-code {
        background-color: #f1f5f9;
        color: #0f172a;
        padding: 0.15rem 0.45rem;
        border-radius: 6px;
        font-size: 0.8rem;
    }
    .service-card-footer {
        padding: 0.8rem 1.25rem;
        background-color: #f8fafc;
        border-top: 1px solid #f1f5f9;
        margin-top: auto;
        display: flex;
        justify-content: flex-end;
    }
    .btn-history-link {
        font-size: 0.825rem;
        font-weight: 600;
        color: #0d6efd;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 0.35rem 0.65rem;
        border-radius: 8px;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .btn-history-link:hover {
        background-color: rgba(13, 110, 253, 0.08);
        color: #0a58ca;
    }
</style>

<div class="dashboard-shell">
    <!-- Top Section Heading -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 page-title mb-1">Service Monitoring Overview</h1>
            <p class="text-muted small mb-0">Real-time health, latency, and 7-day availability across monitored endpoints</p>
        </div>
    </div>

    <!-- Summary KPI Row -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="kpi-label">Online</span>
                    <span class="kpi-icon bg-success bg-opacity-10 text-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </span>
                </div>
                <div class="kpi-value"><?= $online ?></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="kpi-label">Slow</span>
                    <span class="kpi-icon bg-warning bg-opacity-15 text-warning">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </span>
                </div>
                <div class="kpi-value"><?= $slow ?></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="kpi-label">Unknown</span>
                    <span class="kpi-icon bg-secondary bg-opacity-10 text-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                            <line x1="12" y1="17" x2="12.01" y2="17"></line>
                        </svg>
                    </span>
                </div>
                <div class="kpi-value"><?= $unknown ?></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="kpi-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="kpi-label">Failed</span>
                    <span class="kpi-icon bg-danger bg-opacity-10 text-danger">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                    </span>
                </div>
                <div class="kpi-value"><?= $failed ?></div>
            </div>
        </div>
    </div>

    <!-- API Services Grid -->
    <div class="row g-4">
        <?php foreach ($all_service_dash_stats['data'] as $key => $an_api_service): ?>
            <?php
                $status_color = ApiServiceController::get_status_color($an_api_service);
                $border_color = htmlspecialchars($status_color['color'] ?? '#0d6efd', ENT_QUOTES, 'UTF-8');
                $status_class = htmlspecialchars($status_color['class'] ?? 'primary', ENT_QUOTES, 'UTF-8');
                $service_name = htmlspecialchars($an_api_service['api_service_name'] ?? 'Unnamed Service', ENT_QUOTES, 'UTF-8');
                $current_status = htmlspecialchars($an_api_service['current_status'] ?? 'UNKNOWN', ENT_QUOTES, 'UTF-8');
            ?>
            <div class="col-12 col-md-6 col-xl-4 col-xxl-3">
                <div class="service-card" style="border-top-color: <?= $border_color ?>;">
                    <div class="service-card-header">
                        <h2 class="service-name">
                            <span class="text-muted fw-normal me-1"><?= (int)($key + 1) ?>.</span><?= $service_name ?>
                        </h2>
                        <span class="status-pill bg-<?= $status_class ?> bg-opacity-15 text-light">
                            <?= $current_status ?>
                        </span>
                    </div>

                    <div class="card-body p-3">
                        <ul class="metric-list">
                            <li class="metric-row">
                                <span class="metric-key">Last Success</span>
                                <span class="metric-val"><?= $an_api_service['last_successful_check'] ?></span>
                            </li>
                            <li class="metric-row">
                                <span class="metric-key">Last Failure</span>
                                <span class="metric-val"><?= $an_api_service['last_detected_failure'] ?></span>
                            </li>
                            <li class="metric-row">
                                <span class="metric-key">Avg. Response</span>
                                <span class="metric-val"><?= $an_api_service['average_response_time'] ?> ms</span>
                            </li>
                            <li class="metric-row">
                                <span class="metric-key">Availability (7d)</span>
                                <span class="metric-val"><?= $an_api_service['availability_percentage'] ?>%</span>
                            </li>
                            <li class="metric-row">
                                <span class="metric-key">Recent Result</span>
                                <span class="metric-val"><code class="metric-code"><?= $an_api_service['recent_result'] ?></code></span>
                            </li>
                        </ul>
                    </div>

                    <div class="service-card-footer">
                        <a href="#" class="btn-history-link">
                            View History
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="9 18 15 12 9 6"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once(__DIR__.'/../includes/footer.php'); ?>