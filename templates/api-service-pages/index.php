<?php require_once(__DIR__ . '/../../src/Controllers/ApiServiceController.php'); ?>

<?php

$api_service_controller = new ApiServiceController();
$api_services = $api_service_controller->find_all();

?>

<?php require_once(__DIR__ . '/../includes/header.php'); ?>

<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #1e293b;
    }
    .manage-shell {
        max-width: 1520px;
        margin: 0 auto;
        padding: 2rem 1.25rem 3.5rem;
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
        padding: 1.25rem;
        width: 100%;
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
    #service-status-table {
        width: 100% !important;
        table-layout: auto;
        border-collapse: collapse;
    }
    #service-status-table thead th {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #64748b;
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.6rem 0.45rem;
        vertical-align: bottom;
    }
    #service-status-table tbody td {
        font-size: 0.78rem;
        padding: 0.6rem 0.45rem;
        border-color: #f1f5f9;
        vertical-align: middle;
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    #service-status-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .endpoint-url {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.73rem;
        color: #0f172a;
        background-color: #f1f5f9;
        padding: 0.18rem 0.38rem;
        border-radius: 6px;
        display: inline-block;
        overflow-wrap: anywhere;
        word-break: break-all;
    }
    .method-badge {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        padding: 0.2rem 0.45rem;
        border-radius: 6px;
        display: inline-block;
    }
    .method-get {
        background-color: rgba(13, 110, 253, 0.1);
        color: #198754;
    }
    .method-head {
        background-color: rgba(100, 116, 139, 0.14);
        color: #0d6efd;
    }
    .code-pill {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.74rem;
        font-weight: 600;
        color: #0f172a;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 0.12rem 0.36rem;
        border-radius: 6px;
        display: inline-block;
    }
    .numeric-col {
        font-variant-numeric: tabular-nums;
    }
    .action-group {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.25rem;
    }
    .action-btn {
        border-radius: 7px;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.2rem 0.42rem;
    }

    /* DataTables controls polish */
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

    /* Responsive stacked rows on smaller screens so every column & value stays visible with zero horizontal scroll */
    @media (max-width: 1199.98px) {
        #service-status-table thead {
            display: none;
        }
        #service-status-table tbody tr {
            display: block;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            margin-bottom: 0.85rem;
        }
        #service-status-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.4rem 0;
            border-bottom: 1px dashed #f1f5f9;
            text-align: right;
            font-size: 0.84rem;
        }
        #service-status-table tbody td:last-child {
            border-bottom: none;
            padding-top: 0.65rem;
        }
        #service-status-table tbody td::before {
            content: attr(data-label);
            font-weight: 700;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #64748b;
            text-align: left;
            flex-shrink: 0;
        }
        .endpoint-url {
            text-align: right;
        }
        .action-group {
            justify-content: flex-end;
        }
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
        <table id="service-status-table" class="table table-hover align-middle mb-0 w-100">
            <thead>
                <tr>
                    <th>Service Name</th>
                    <th>URL</th>
                    <th>Description</th>
                    <th>Method</th>
                    <th>Enabled</th>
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
                        $enabled = ($a_service['enabled'] ?? false);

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
                        <td data-label="Service Name" class="fw-semibold text-dark"><?= $name ?></td>
                        <td data-label="URL">
                            <span class="endpoint-url"><?= $url ?></span>
                        </td>
                        <td data-label="Description" class="text-muted"><?= $description ?></td>
                        <td data-label="Method">
                            <span class="method-badge <?= $method_badge_class ?>"><?= $method ?></span>
                        </td>
                        <td>
                                <span class="badge <?= $enabled ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $enabled ? 'enabled' : 'disabled' ?>
                                </span>
                            </td>
                        <td data-label="Expected Code">
                            <span class="code-pill"><?= $expected_code ?></span>
                        </td>
                        <td data-label="Interval" class="numeric-col"><?= $check_interval ?>s</td>
                        <td data-label="Timeout" class="numeric-col"><?= $timeout ?>s</td>
                        <td data-label="Warning" class="numeric-col"><?= $warning_threshold ?> ms</td>
                        <td data-label="Created" class="numeric-col text-muted"><?= $created_at ?></td>
                        <td data-label="Updated" class="numeric-col text-muted"><?= $updated_at ?></td>
                        <td data-label="Actions" class="text-end">
                            <div class="action-group">
                                <a href="/api-service/edit/<?= $a_service['id'] ?>" class="btn btn-sm btn-outline-primary action-btn">Edit</a>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#confirm-enable-disable<?= $a_service['id'] ?>" class="btn btn-sm btn-outline-<?= $enabled ? 'warning' : 'success' ?> action-btn"><?= $enabled ? 'Disable' : 'Enable' ?></a>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#confirm-delete<?= $a_service['id'] ?>" class="btn btn-sm btn-outline-danger action-btn">Delete</a>


                                   <!-- MODALS STARTS HERE -->


                                <div class="modal fade" id="confirm-enable-disable<?= $a_service['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST" action="/process/api-service/enable-or-disable">
                                                <?= CSRF::csrfField() ?>
                                                <input type="hidden" name="api_id" value="<?= $a_service['id'] ?>">
                                                <input type="hidden" name="status" value="<?= $a_service['enabled'] ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="staticBackdropLabel">Confirmation</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="text-center">
                                                    are you sure you want to <?= $enabled ? 'disable' : 'enable' ?> <?= $a_service['name'] ?> ?
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" name="enable_disable" class="btn btn-success">Confirm</button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>










                                <div class="modal fade" id="confirm-delete<?= $a_service['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST" action="/process/api-service/delete">
                                                <?= CSRF::csrfField() ?>
                                                <input type="hidden" name="host_id" value="<?= $a_service['id'] ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="staticBackdropLabel">Confirmation</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="text-center">
                                                    are you sure you want to delete <?= $a_service['name'] ?> ?
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" name="enable_disable" class="btn btn-success">Confirm</button>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>




                                <!-- MODALS ENDS HERE -->

                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        new DataTable('#service-status-table', {
            responsive: false,
            autoWidth: false,
            scrollX: false,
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