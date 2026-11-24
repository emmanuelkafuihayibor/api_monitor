<?php
require_once(__DIR__ . '/../../src/Controllers/HostController.php');
require_once(__DIR__.'/../../src/Controllers/ConfigManagerController.php');
$host_controller = new HostController();
?>

<?php



$all_hosts = $host_controller->getAllHosts();
// print_r($all_hosts);


$history_config = ConfigManagerController::monitoringConfig();
$cron_config = ConfigManagerController::cronConfig();
// print_r($history_config);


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
            <h1 class="h4 page-title mb-1">Settings</h1>
            <p class="text-muted small mb-0">Manage your account and system settings here</p>
        </div>

    </div>

    <div class="row">

        <div class="card">
            <div class="card-header">Administrator Settings</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="card shadow-lg">
                            <div class="card-header">Change Username</div>
                            <div class="card-body">
                                <form action="/process/change-username" method="POST">
                                    <div class="form-group">
                                        <label for="">Username</label>
                                        <input type="text" name="username" class="form-control">
                                    </div>

                                    <div class="form-group mt-2">
                                        <label for="">Confirm Password</label>
                                        <input type="password" name="password" class="form-control">
                                    </div>

                                    <div class="form-group mt-3">
                                        <input type="submit" name="change_username" class="btn btn-primary" value="change username">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-6">
                        <div class="card shadow-lg">
                            <div class="card-header">Change Password</div>
                            <div class="card-body">
                                <form action="/process/change-password" method="POST">
                                    <div class="form-group">
                                        <label for="">Old Password</label>
                                        <input type="password" name="password" class="form-control">
                                    </div>

                                    <div class="form-group mt-2">
                                        <label for="">Confirm Password</label>
                                        <input type="password" name="new_password" class="form-control">
                                    </div>

                                    <div class="form-group mt-2">
                                        <label for="">Confirm New Password</label>
                                        <input type="password" name="confirm_new_password" class="form-control">
                                    </div>

                                    <div class="form-group mt-3">
                                        <input type="submit" name="change_username" class="btn btn-primary" value="change password">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <div class="card mt-5">
            <div class="card-header">Monitoring History Management</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6 mt-3">
                        <div class="card shadow-lg">
                            <div class="card-header">Monitoring History Configuration</div>
                            <div class="card-body">
                                <form action="/process/save-monitoring-config" method="POST">

                                    <?= CSRF::csrfField() ?>

                                    <div class="form-group mt-2">

                                        <table class="table table-stripped">
                                            <thead>
                                                <tr>
                                                    <th>Config</th>
                                                    <th>Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>



                                                <tr>
                                                    <td>Clear histories older than </td>
                                                    <td><select name="days" id="" class="form-control">
                                                            <option <?= $history_config['days'] == '1' ? 'selected' : '' ?> value="1">1 day</option>
                                                            <option <?= $history_config['days'] == '7' ? 'selected' : '' ?> value="7">7 days</option>
                                                            <option <?= $history_config['days'] == '30' ? 'selected' : '' ?> value="30">30 days</option>
                                                            <option <?= $history_config['days'] == '60' ? 'selected' : '' ?> value="60">60 days</option>
                                                            <option <?= $history_config['days'] == '90' ? 'selected' : '' ?> value="90">90 days (system defaut)</option>
                                                        </select></td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="form-group mt-3">
                                        <input type="submit" name="save" class="btn btn-success" value="save">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-6 mt-3">
                        <div class="card shadow-lg">
                            <div class="card-header">Clear Monitoring History</div>
                            <div class="card-body">
                                <form action="/process/clear-monitoring-history" method="POST">

                                <?= CSRF::csrfField() ?>

                                    <div class="alert alert-danger">
                                        <strong>Clear All Monitoring Histories</strong>
                                    </div>

                                    <div class="form-group mt-2">
                                        <label for="">Confirm Password</label>
                                        <input type="password" name="password" class="form-control">
                                    </div>

                                    <div class="form-group mt-3">
                                        <input type="submit" name="clear" class="btn btn-danger" value="clear history">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <div class="card mt-5">
            <div class="card-header">Cron Job Management</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6 mt-3">
                        <div class="card shadow-lg">
                            <div class="card-header">Cron Job Configuration</div>
                            <div class="card-body">
                                <form action="/process/save-cron-config" method="POST">

                                <?= CSRF::csrfField() ?>


                                    <div class="form-group mt-2">

                                        <table class="table table-stripped">
                                            <thead>
                                                <tr>
                                                    <th>Config</th>
                                                    <th>Value</th>
                                                </tr>
                                            </thead>
                                            <tbody>



                                                <tr>
                                                    <td>Clear cron logs older than </td>
                                                    <td><select name="days" id="" class="form-control">
                                                          <option <?= $cron_config['days'] == '1' ? 'selected' : '' ?> value="1">1 day</option>
                                                            <option <?= $cron_config['days'] == '7' ? 'selected' : '' ?> value="7">7 days</option>
                                                            <option <?= $cron_config['days'] == '30' ? 'selected' : '' ?> value="30">30 days</option>
                                                            <option <?= $cron_config['days'] == '60' ? 'selected' : '' ?> value="60">60 days</option>
                                                            <option <?= $cron_config['days'] == '90' ? 'selected' : '' ?> value="90">90 days (system defaut)</option>
                                                       </select>
                                                        </td>
                                                </tr>

                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="form-group mt-3">
                                        <input type="submit" name="save" class="btn btn-success" value="save">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>


                    <div class="col-sm-6 mt-3">
                        <div class="card shadow-lg">
                            <div class="card-header">Clear Cron Log</div>
                            <div class="card-body">
                                <form action="/process/clear-cron-log" method="POST">


                                    <?= CSRF::csrfField() ?>

                                    <div class="alert alert-danger">
                                        <strong>Clear All Cron Logs</strong>
                                    </div>

                                    <div class="form-group mt-2">
                                        <label for="">Confirm Password</label>
                                        <input type="password" name="password" class="form-control">
                                    </div>

                                    <div class="form-group mt-3">
                                        <input type="submit" name="clear" class="btn btn-danger" value="clear cron log">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>




    </div>


</div>



<?php require_once(__DIR__ . '/../includes/footer.php'); ?>