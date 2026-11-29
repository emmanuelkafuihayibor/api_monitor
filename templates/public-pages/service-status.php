<?php



require_once __DIR__ . '/../../src/Controllers/ApiServiceController.php';



$api_service_controller = new ApiServiceController();

$all_service_dash_stats = $api_service_controller->all_api_services();



$online  = (int) ($all_service_dash_stats['online'] ?? 0);

$failed  = (int) ($all_service_dash_stats['failed'] ?? 0);

$slow    = (int) ($all_service_dash_stats['slow'] ?? 0);

$unknown = (int) ($all_service_dash_stats['unknown'] ?? 0);



require_once __DIR__ . '/includes/header.php';



function dashboard_escape($value): string

{

    return htmlspecialchars((string) ($value ?? 'N/A'), ENT_QUOTES, 'UTF-8');

}

?>



<style>

    body {

        background: #f4f6f9;

        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;

        color: #1e293b;

    }



    .dashboard-shell {

        max-width: 1600px;

        margin: 0 auto;

        padding: 2rem 1.5rem 3.5rem;

    }



    .page-title {

        color: #0f172a;

        font-weight: 700;

        letter-spacing: -0.02em;

    }



    .kpi-card {

        height: 100%;

        padding: 1.2rem 1.35rem;

        background: #fff;

        border: 1px solid rgba(15, 23, 42, .06);

        border-radius: 14px;

        box-shadow: 0 4px 16px rgba(15, 23, 42, .04);

    }



    .kpi-label {

        color: #64748b;

        font-size: .78rem;

        font-weight: 700;

        letter-spacing: .06em;

        text-transform: uppercase;

    }



    .kpi-value {

        color: #0f172a;

        font-size: 2.1rem;

        font-weight: 700;

        line-height: 1.2;

        font-variant-numeric: tabular-nums;

    }



    .kpi-icon {

        width: 40px;

        height: 40px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        border-radius: 10px;

        flex-shrink: 0;

    }



    .services-panel {

        overflow: hidden;

        background: #fff;

        border: 1px solid rgba(15, 23, 42, .07);

        border-radius: 14px;

        box-shadow: 0 4px 18px rgba(15, 23, 42, .04);

    }



    .services-panel-header {

        display: flex;

        flex-wrap: wrap;

        align-items: center;

        justify-content: space-between;

        gap: .75rem;

        padding: 1.15rem 1.25rem;

        border-bottom: 1px solid #e9eef5;

    }



    .services-panel-header h2 {

        margin: 0;

        color: #0f172a;

        font-size: 1rem;

        font-weight: 700;

    }



    .table-responsive {

        width: 100%;

    }



    .services-table {

        min-width: 1050px;

        margin: 0;

        vertical-align: middle;

    }



    .services-table thead th {

        padding: .9rem 1rem;

        color: #64748b;

        background: #f8fafc;

        border-bottom: 1px solid #e9eef5;

        font-size: .72rem;

        font-weight: 700;

        letter-spacing: .055em;

        text-transform: uppercase;

        white-space: nowrap;

    }



    .services-table tbody td {

        padding: 1rem;

        color: #334155;

        border-bottom: 1px solid #eef2f7;

        font-size: .875rem;

        white-space: nowrap;

    }



    .services-table tbody tr:last-child td {

        border-bottom: 0;

    }



    .services-table tbody tr:hover {

        background: #f8fbff;

    }



    .service-name {

        color: #0f172a;

        font-weight: 650;

    }



    .service-index {

        display: inline-flex;

        width: 26px;

        height: 26px;

        align-items: center;

        justify-content: center;

        margin-right: .55rem;

        color: #64748b;

        background: #f1f5f9;

        border-radius: 7px;

        font-size: .75rem;

        font-weight: 700;

    }



    .status-pill {

        display: inline-flex;

        align-items: center;

        gap: .4rem;

        padding: .35rem .65rem;

        border-radius: 999px;

        font-size: .72rem;

        font-weight: 750;

        letter-spacing: .035em;

        text-transform: uppercase;

    }



    .status-dot {

        width: 7px;

        height: 7px;

        display: inline-block;

        border-radius: 50%;

        background: currentColor;

    }



    .metric-number {

        color: #0f172a;

        font-weight: 650;

        font-variant-numeric: tabular-nums;

    }



    .recent-result {

        display: inline-block;

        max-width: 190px;

        overflow: hidden;

        padding: .25rem .45rem;

        color: #475569;

        background: #f1f5f9;

        border-radius: 6px;

        text-overflow: ellipsis;

        vertical-align: middle;

    }



    .btn-history-link {

        display: inline-flex;

        align-items: center;

        gap: .35rem;

        padding: .4rem .65rem;

        color: #0d6efd;

        background: rgba(13, 110, 253, .07);

        border-radius: 7px;

        font-size: .8rem;

        font-weight: 650;

        text-decoration: none;

    }



    .btn-history-link:hover {

        color: #0a58ca;

        background: rgba(13, 110, 253, .13);

    }



    .empty-state {

        padding: 3rem 1rem !important;

        color: #64748b !important;

        text-align: center;

    }



    @media (max-width: 575.98px) {

        .dashboard-shell {

            padding: 1.25rem .75rem 2rem;

        }



        .kpi-value {

            font-size: 1.8rem;

        }

    }

</style>



<style>
    #dashboard-controls {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 999999;
        display: flex;
        gap: 10px;

        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
    }

    #dashboard-controls.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .dashboard-control-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        color: #fff;
        background: rgba(13, 110, 253, 0.95);
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.25);
        cursor: pointer;
        transition: background .2s ease, transform .2s ease;
    }

    .dashboard-control-btn:hover {
        background: #0b5ed7;
        transform: scale(1.03);
    }

    .dashboard-control-btn.secondary {
        background: rgba(30, 41, 59, 0.95);
    }

    .dashboard-control-btn.secondary:hover {
        background: #0f172a;
    }
</style>



<div id="dashboard-controls">
    <button id="fullscreen-toggle-btn" class="dashboard-control-btn secondary" type="button">
        <i class="bi bi-fullscreen" id="fullscreen-toggle-icon"></i>
        <span id="fullscreen-toggle-text">Enter Full Screen</span>
    </button>

    <button id="dashboard-exit-btn" class="dashboard-control-btn" type="button">
        <i class="bi bi-house-door-fill"></i>
        Go to Dashboard
    </button>
</div>


<script>
(() => {
    'use strict';

    const controls = document.getElementById('dashboard-controls');
    const fullscreenBtn = document.getElementById('fullscreen-toggle-btn');
    const fullscreenIcon = document.getElementById('fullscreen-toggle-icon');
    const fullscreenText = document.getElementById('fullscreen-toggle-text');
    const dashboardBtn = document.getElementById('dashboard-exit-btn');

    let hideTimeout;
    let hoveringControls = false;

    function scheduleHide() {
        clearTimeout(hideTimeout);
        hideTimeout = setTimeout(() => {
            if (!hoveringControls) controls.classList.remove('show');
        }, 3000);
    }

    function showControls() {
        controls.classList.add('show');
        scheduleHide();
    }

    function updateFullscreenButton() {
        const isFullscreen = Boolean(document.fullscreenElement);
        fullscreenText.textContent = isFullscreen ? 'Exit Full Screen' : 'Enter Full Screen';
        fullscreenIcon.className = isFullscreen ? 'bi bi-fullscreen-exit' : 'bi bi-fullscreen';
    }

    async function toggleFullscreen() {
        try {
            if (document.fullscreenElement) {
                await document.exitFullscreen();
            } else {
                await document.documentElement.requestFullscreen();
            }
        } catch (error) {
            console.warn('Unable to toggle fullscreen:', error);
        }
    }

    // Show controls on mouse movement / touch
    document.addEventListener('mousemove', showControls);
    document.addEventListener('touchstart', showControls, { passive: true });

    // Keep controls visible while the cursor is over them
    controls.addEventListener('mouseenter', () => {
        hoveringControls = true;
        clearTimeout(hideTimeout);
    });
    controls.addEventListener('mouseleave', () => {
        hoveringControls = false;
        scheduleHide();
    });

    fullscreenBtn.addEventListener('click', toggleFullscreen);
    dashboardBtn.addEventListener('click', () => {
        window.location.href = '/';
    });

    // Keeps the label correct, including when the user presses ESC or F11
    document.addEventListener('fullscreenchange', updateFullscreenButton);
    updateFullscreenButton();
})();
</script>



<div class="dashboard-shell">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <div>

            <h1 class="h4 page-title mb-1">Service Monitoring Overview</h1>

            <p class="text-muted small mb-0">

                Real-time health, latency, and 7-day availability across monitored endpoints

            </p>

        </div>

        <span class="small text-muted">

            <span class="me-1 d-inline-block rounded-circle bg-success" style="width:8px;height:8px;"></span>

            Auto-refreshes every 30 seconds

        </span>

    </div>



    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">

            <div class="kpi-card">

                <div class="d-flex justify-content-between align-items-start mb-2">

                    <span class="kpi-label">Online</span>

                    <span class="kpi-icon bg-success bg-opacity-10 text-success">

                        <i class="bi bi-check-circle fs-5"></i>

                    </span>

                </div>

                <div class="kpi-value" id="online-count"><?= $online ?></div>

            </div>

        </div>



        <div class="col-6 col-xl-3">

            <div class="kpi-card">

                <div class="d-flex justify-content-between align-items-start mb-2">

                    <span class="kpi-label">Slow</span>

                    <span class="kpi-icon bg-warning bg-opacity-10 text-warning">

                        <i class="bi bi-clock-history fs-5"></i>

                    </span>

                </div>

                <div class="kpi-value" id="slow-count"><?= $slow ?></div>

            </div>

        </div>



        <div class="col-6 col-xl-3">

            <div class="kpi-card">

                <div class="d-flex justify-content-between align-items-start mb-2">

                    <span class="kpi-label">Unknown</span>

                    <span class="kpi-icon bg-secondary bg-opacity-10 text-secondary">

                        <i class="bi bi-question-circle fs-5"></i>

                    </span>

                </div>

                <div class="kpi-value" id="unknown-count"><?= $unknown ?></div>

            </div>

        </div>



        <div class="col-6 col-xl-3">

            <div class="kpi-card">

                <div class="d-flex justify-content-between align-items-start mb-2">

                    <span class="kpi-label">Failed</span>

                    <span class="kpi-icon bg-danger bg-opacity-10 text-danger">

                        <i class="bi bi-x-circle fs-5"></i>

                    </span>

                </div>

                <div class="kpi-value" id="failed-count"><?= $failed ?></div>

            </div>

        </div>

    </div>



    <section class="services-panel">

        <div class="services-panel-header">

            <div>

                <h2>Monitored API Services</h2>

                <div class="small text-muted mt-1">Current status and performance details</div>

            </div>

            <span class="badge bg-light text-dark border" id="service-count">

                <?= count($all_service_dash_stats['data'] ?? []) ?> services

            </span>

        </div>



        <div class="table-responsive">

            <table class="table services-table" id="services-table">

                <thead>

                    <tr>

                        <th>Service</th>

                        <th>Status</th>

                        <th>Last Success</th>

                        <th>Last Failure</th>

                        <th>Avg. Response</th>

                        <th>Availability (7d)</th>

                        <th>Recent Result</th>

                    </tr>

                </thead>

                <tbody id="services-container" aria-live="polite">

                    <?php foreach (($all_service_dash_stats['data'] ?? []) as $key => $service): ?>

                        <?php

                            $statusColor = ApiServiceController::get_status_color($service);

                            $statusClass = preg_replace('/[^a-zA-Z0-9_-]/', '', $statusColor['class'] ?? 'secondary');

                            $statusText = $service['current_status'] ?? 'UNKNOWN';

                        ?>

                        <tr>

                            <td>

                                <span class="service-index"><?= (int) $key + 1 ?></span>

                                <span class="service-name"><?= dashboard_escape($service['api_service_name'] ?? 'Unnamed Service') ?></span>

                            </td>

                            <td>

                                <span class="status-pill bg-<?= dashboard_escape($statusClass) ?> bg-opacity-10 text-light">

                                    <span class="status-dot"></span>

                                    <?= dashboard_escape($statusText) ?>

                                </span>

                            </td>

                            <td><?= dashboard_escape($service['last_successful_check'] ?? 'N/A') ?></td>

                            <td><?= dashboard_escape($service['last_detected_failure'] ?? 'N/A') ?></td>

                            <td class="metric-number"><?= dashboard_escape($service['average_response_time'] ?? 'N/A') ?> ms</td>

                            <td class="metric-number"><?= dashboard_escape($service['availability_percentage'] ?? 'N/A') ?>%</td>

                            <td><code class="recent-result"><?= dashboard_escape($service['recent_result'] ?? 'N/A') ?></code></td>

                        </tr>

                    <?php endforeach; ?>



                    <?php if (empty($all_service_dash_stats['data'])): ?>

                        <tr>

                            <td colspan="8" class="empty-state">No API services have been added yet.</td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>









<script>

(() => {

    'use strict';



// This assumes the AJAX endpoint is publicly accessible at /ajax/dashboard-stats.php.

    const dashboardEndpoint = '/ajax/dashboard-stats.php';

    const refreshInterval = 30000;

    const servicesContainer = document.getElementById('services-container');

    let requestInProgress = false;



    const escapeHTML = (value) => String(value ?? 'N/A').replace(/[&<>"']/g, (char) => ({

        '&': '&amp;',

        '<': '&lt;',

        '>': '&gt;',

        '"': '&quot;',

        "'": '&#039;'

    })[char]);



    function setText(id, value) {

        const element = document.getElementById(id);

        if (element) element.textContent = value ?? 0;

    }



    function renderService(service, index) {

        const statusClass = String(service.status_class ?? 'secondary')

            .replace(/[^a-zA-Z0-9_-]/g, '');

        const statusColor = ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'dark']

            .includes(statusClass) ? statusClass : 'secondary';



        return `

            <tr>

                <td>

                    <span class="service-index">${index + 1}</span>

                    <span class="service-name">${escapeHTML(service.api_service_name ?? 'Unnamed Service')}</span>

                </td>

                <td>

                    <span class="status-pill bg-${statusColor} bg-opacity-10 text-light">

                        <span class="status-dot"></span>

                        ${escapeHTML(service.current_status ?? 'UNKNOWN')}

                    </span>

                </td>

                <td>${escapeHTML(service.last_successful_check)}</td>

                <td>${escapeHTML(service.last_detected_failure)}</td>

                <td class="metric-number">${escapeHTML(service.average_response_time)} ms</td>

                <td class="metric-number">${escapeHTML(service.availability_percentage)}%</td>

                <td><code class="recent-result">${escapeHTML(service.recent_result)}</code></td>

            </tr>`;

    }



    async function refreshDashboard() {

        if (requestInProgress || document.hidden) return;



        requestInProgress = true;



        try {

            const response = await fetch(dashboardEndpoint, {

                method: 'GET',

                headers: {

                    'Accept': 'application/json',

                    'X-Requested-With': 'XMLHttpRequest'

                },

                cache: 'no-store',

                credentials: 'same-origin'

            });



            if (!response.ok) {

                throw new Error(`Dashboard request failed (${response.status}).`);

            }



            const result = await response.json();



            if (!result.success || !result.stats || !Array.isArray(result.services)) {

                throw new Error(result.message || 'Invalid dashboard response.');

            }



            setText('online-count', result.stats.online);

            setText('slow-count', result.stats.slow);

            setText('unknown-count', result.stats.unknown);

            setText('failed-count', result.stats.failed);



            const count = document.getElementById('service-count');

            if (count) count.textContent = `${result.services.length} services`;



            servicesContainer.innerHTML = result.services.length

                ? result.services.map(renderService).join('')

                : '<tr><td colspan="8" class="empty-state">No API services have been added yet.</td></tr>';



        } catch (error) {

            console.error('Unable to refresh dashboard:', error);

        } finally {

            requestInProgress = false;

        }

    }



// Refresh once when the page loads, then every 30 seconds.

    refreshDashboard();

    window.setInterval(refreshDashboard, refreshInterval);



    document.addEventListener('visibilitychange', () => {

        if (!document.hidden) refreshDashboard();

    });

})();

</script>





<?php require_once __DIR__ . '/includes/footer.php'; ?>