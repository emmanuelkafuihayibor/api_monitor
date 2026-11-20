<?php
require_once(__DIR__ . '/../../src/Controllers/MonitoringHistoryController.php');
require_once(__DIR__.'/../../src/Controllers/ApiServiceController.php');

$monitoring_history_controller = new MonitoringHistoryController();
$api_service_controller =  new ApiServiceController();

$all_api_services = $api_service_controller->find_all();


// print_r($_SESSION['monitoring_history']['api_service_details']['name']);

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


    <div class="row mb-5">
        <div class="col-sm-4">
            <div class="card shadow-lg">
            <div class="card-header">API Service History</div>
            <div class="card-body">
                <form action="/process/load-history" method="POST">
                 <div class="form-group">
                    <select name="api_service_id" id="" class="form-control">
                     <option value=""></option>

                     <?php foreach($all_api_services as $an_api_service): ?>

                        <option value="<?= $an_api_service['id'] ?>"><?= $an_api_service['name'] ?></option>

                        <?php endforeach; ?>
                     
                 </select>  
                 </div>    

                 <div class="form-group mt-3">
                    <input type="submit" name="load_history" value="load" class="btn btn-primary">
                 </div>
                </form>
            </div>
        </div>
        </div>
    </div>



    <?php if(isset($_SESSION['monitoring_history'])){ ?>

    <!-- Top Header & Primary CTA -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h4 page-title mb-1">History</h1>
            <p class="text-muted small mb-0">Monitoring history of <?= $_SESSION['monitoring_history']['api_service_details']['name'] ?></p>
        </div>
        <a href="/hosts/add" class="btn btn-primary btn-add-host">
            <i class="bi bi-plus-lg"></i>
            export
        </a>
    </div>

    <!-- Table Card -->
    <div class="table-card">
        <div class="table-responsive">
            <table id="host-table" class="table table-hover align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th>Host Name</th>
                        <th>Allowed HTTP</th>
                        <th>Ports</th>
                        <th>Allow Loopback</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_hosts as $a_host): ?>
                        <?php
                        $name = htmlspecialchars($a_host['host_name'] ?? '', ENT_QUOTES, 'UTF-8');
                        $allowed_http = htmlspecialchars($a_host['allowed_http'] ?? '', ENT_QUOTES, 'UTF-8');
                        $ports = $a_host['ports'] ?? [];
                        $allow_loopback = ($a_host['allow_loop_back'] ?? false);
                        $status = ($a_host['status'] ?? false);
                        $created_at = htmlspecialchars($a_host['created_at'] ?? '', ENT_QUOTES, 'UTF-8');
                        $updated_at = htmlspecialchars($a_host['updated_at'] ?? '', ENT_QUOTES, 'UTF-8');

                        $created_at = htmlspecialchars($a_host['created_at'] ?? '', ENT_QUOTES, 'UTF-8');
                        $updated_at = htmlspecialchars($a_host['updated_at'] ?? '', ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr>
                            <td class="fw-semibold text-dark text-nowrap"><?= $name ?></td>
                            <td>
                                <span class="endpoint-url" title="<?= $allowed_http ?>"><?= $allowed_http ?></span>
                            </td>

                            <td>
                                <code><?= $ports ?></code>
                            </td>

                            <td>
                                <span class="badge <?= $allow_loopback ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= $allow_loopback ? 'Yes' : 'No' ?>
                                </span>
                            </td>


                            <td>
                                <span class="badge <?= $status ? 'bg-success' : 'bg-danger' ?>">
                                    <?= $status ? 'enabled' : 'disabled' ?>
                                </span>
                            </td>

                            <td class="numeric-col text-muted"><?= $created_at ?></td>
                            <td class="numeric-col text-muted"><?= $updated_at ?></td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="/host/edit/<?= $a_host['id'] ?>" class="btn btn-sm btn-outline-primary action-btn">Edit</a>
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#confirm-enable-disable<?= $a_host['id'] ?>" class="btn btn-sm btn-outline-<?= $status ? 'warning' : 'success' ?> action-btn"><?= $status ? 'Disable' : 'Enable' ?></a>
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#confirm-delete<?= $a_host['id'] ?>" class="btn btn-sm btn-outline-danger action-btn">Delete</a>
                                </div>

                                <!-- MODALS STARTS HERE -->


                                <div class="modal fade" id="confirm-enable-disable<?= $a_host['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST" action="/process/host/enable-or-disable">
                                                <?= CSRF::csrfField() ?>
                                                <input type="hidden" name="host_id" value="<?= $a_host['id'] ?>">
                                                <input type="hidden" name="status" value="<?= $a_host['status'] ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="staticBackdropLabel">Confirmation</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="text-center">
                                                    are you sure you want to <?= $status ? 'disable' : 'enable' ?> <?= $a_host['host_name'] ?> ?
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










                                <div class="modal fade" id="confirm-delete<?= $a_host['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form method="POST" action="/process/host/delete">
                                                <?= CSRF::csrfField() ?>
                                                <input type="hidden" name="host_id" value="<?= $a_host['id'] ?>">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="staticBackdropLabel">Confirmation</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="text-center">
                                                    are you sure you want to delete <?= $a_host['host_name'] ?> ?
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

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php } ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        new DataTable('#host-table', {
            responsive: true,
            autoWidth: false,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [
                [0, 'asc']
            ],
            columnDefs: [{
                searchable: true,
                orderable: false,

            }],
            language: {
                searchPlaceholder: 'Search Hosts...',
                emptyTable: 'No hosts available.'
            }
        });
    });
</script>

<?php require_once(__DIR__ . '/../includes/footer.php'); ?>