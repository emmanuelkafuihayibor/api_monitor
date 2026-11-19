<?php require_once(__DIR__ . '/../../src/Controllers/ApiServiceController.php'); ?>

<?php

$api_services = [
    ['name' => 'Service 1', 'url' => 'https://api.example.com/service1', 'description' => 'Example API Service 1', 'http_method' => 'GET', 'expected_code' => 200, 'check_interval' => 60, 'timeout' => 30, 'warning_threshold' => 500, 'created_at' => '2024-06-01', 'updated_at' => '2024-06-01'],
    ['name' => 'Service 2', 'url' => 'https://api.example.com/service2', 'description' => 'Example API Service 2', 'http_method' => 'HEAD', 'expected_code' => 201, 'check_interval' => 60, 'timeout' => 30, 'warning_threshold' => 500, 'created_at' => '2024-06-01', 'updated_at' => '2024-06-01'],
    ['name' => 'Service 3', 'url' => 'https://api.example.com/service3', 'description' => 'Example API Service 3', 'http_method' => 'HEAD', 'expected_code' => 200, 'check_interval' => 60, 'timeout' => 30, 'warning_threshold' => 500, 'created_at' => '2024-06-01', 'updated_at' => '2024-06-01'],
];

?>

<?php require_once(__DIR__ . '/../includes/header.php'); ?>

<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #1e293b;
        overflow-x: hidden;
    }
    .manage-shell {
        max-width: 1440px;
        margin: 0 auto;
        padding: 2rem 1.5rem 3.5rem;
    }
    .page-title {
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #0f172a;
    }
    .table-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 16px;
        box-shadow: 0 8px 28px rgba(15, 23, 42, 0.05);
        padding: 1.5rem;
        overflow: hidden;
    }
    .btn-add-service {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 10px;
        padding: 0.58rem 1.1rem;
        font-size: 0.875rem;
        font-weight: 600;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .btn-add-service:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.22);
    }
    #service-status-table thead th {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
        padding: 0.75rem 0.6rem;
    }
    #service-status-table tbody td {
        font-size: 0.84rem;
        padding: 0.75rem 0.6rem;
        border-color: #f1f5f9;
        vertical-align: middle;
    }
    #service-status-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .endpoint-url {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.78rem;
        color: #0f172a;
        background-color: #f1f5f9;
        padding: 0.18rem 0.45rem;
        border-radius: 6px;
        display: inline-block;
        max-width: 170px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        vertical-align: middle;
    }
    .desc-cell {
        max-width: 170px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .method-badge {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        padding: 0.22rem 0.5rem;
        border-radius: 6px;
        display: inline-block;
    }
    .method-get {
        background-color: rgba(13, 110, 253, 0.1);
        color: #198754
    }
   
    .method-head {
        background-color: rgba(100, 116, 139, 0.14);
        color: #0d6efd;
    }
    .code-pill {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.78rem;
        font-weight: 600;
        color: #0f172a;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 0.14rem 0.42rem;
        border-radius: 6px;
    }
    .numeric-col {
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .action-group {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        white-space: nowrap;
    }
    .action-btn {
        border-radius: 7px;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 0.25rem 0.5rem;
    }
    /* DataTables spacing polish */
    div.dt-container .dt-search input,
    div.dataTables_wrapper .dataTables_filter input {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 0.35rem 0.7rem;
        font-size: 0.85rem;
    }
    div.dt-container .dt-length select,
    div.dataTables_wrapper .dataTables_length select {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 0.3rem 0.55rem;
        font-size: 0.85rem;
    }
</style>

<div class="manage-shell">
    <!-- Top Header & Primary CTA -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 page-title mb-1">API Services</h1>
            <p class="text-muted small mb-0">Manage endpoints, request methods, status expectations, and check intervals</p>
        </div>
        <a href="/api-service/add" class="btn btn-primary btn-add-service">
            <i class="bi bi-plus-lg"></i>
            Add Service
        </a>
    </div>

    <!-- Table Card -->
    <div class="table-card">
        <div class="table-responsive">
            <table id="service-status-table" class="table table-hover align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th>Service Name</th>
                        <th>URL</th>
                        <th>Description</th>
                        <th>Method</th>
                        <th>Expected Code</th>
                        <th>Interval</th>
                        <th>Timeout</th>
                        <th>Warning</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($api_services as $a_service): ?>
                        <?php
                            $name = htmlspecialchars($a_service['name'] ?? '', ENT_QUOTES, 'UTF-8');
                            $url = htmlspecialchars($a_service['url'] ?? '', ENT_QUOTES, 'UTF-8');
                            $description = htmlspecialchars($a_service['description'] ?? '', ENT_QUOTES, 'UTF-8');
                            $method_raw = strtoupper(trim($a_service['http_method'] ?? 'GET'));
                            $method = htmlspecialchars($method_raw, ENT_QUOTES, 'UTF-8');
                            $method_badge_class = match ($method_raw) {
                                'HEAD' => 'method-head',
                                default => 'method-get',
                            };
                            $expected_code = (int)($a_service['expected_code'] ?? 200);
                            $check_interval = (int)($a_service['check_interval'] ?? 60);
                            $timeout = (int)($a_service['timeout'] ?? 30);
                            $warning_threshold = (int)($a_service['warning_threshold'] ?? 500);
                            $created_at = htmlspecialchars($a_service['created_at'] ?? '', ENT_QUOTES, 'UTF-8');
                            $updated_at = htmlspecialchars($a_service['updated_at'] ?? '', ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr>
                            <td class="fw-semibold text-dark text-nowrap"><?= $name ?></td>
                            <td>
                                <span class="endpoint-url" title="<?= $url ?>"><?= $url ?></span>
                            </td>
                            <td class="text-muted desc-cell" title="<?= $description ?>"><?= $description ?></td>
                            <td>
                                <span class="method-badge <?= $method_badge_class ?>"><?= $method ?></span>
                            </td>
                            <td>
                                <span class="code-pill"><?= $expected_code ?></span>
                            </td>
                            <td class="numeric-col"><?= $check_interval ?>s</td>
                            <td class="numeric-col"><?= $timeout ?>s</td>
                            <td class="numeric-col"><?= $warning_threshold ?> ms</td>
                            <td class="numeric-col text-muted"><?= $created_at ?></td>
                            <td class="numeric-col text-muted"><?= $updated_at ?></td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="/api-service/edit/12" class="btn btn-sm btn-outline-primary action-btn">Edit</a>
                                    <a href="/api-service/enable-or-disable" class="btn btn-sm btn-outline-warning action-btn">Disable</a>
                                    <a href="/api-service/delete" class="btn btn-sm btn-outline-danger action-btn">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        new DataTable('#service-status-table', {
            responsive: true,
            autoWidth: false,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [
                [0, 'asc']
            ],
            columnDefs: [{
                searchable: false,
                orderable: false,
                targets: 10
            }],
            language: {
                searchPlaceholder: 'Search API service...',
                emptyTable: 'No API services available.'
            }
        });
    });
</script>

<?php require_once(__DIR__ . '/../includes/footer.php'); ?>