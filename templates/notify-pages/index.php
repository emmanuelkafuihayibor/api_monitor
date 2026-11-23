<?php
require_once(__DIR__ . '/../../src/Controllers/NotifyController.php');
$notify_controller = new NotifyController();
$notify_config = $notify_controller->find_all()[0];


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
            <h1 class="h4 page-title mb-1">Notification Settings</h1>
            <p class="text-muted small mb-0">Manage your notification settings here</p>
        </div>

    </div>

    <div class="row mb-4">
        <div class="col-sm-6">
            <div class="card shadow-lg">
                <div class="card-header">Notification Status</div>
                <div class="card-body">

                <?php if($notify_config['status'] == '1'){  ?>
                    <div class="alert alert-success p-3">
                        <strong>email notifications will be sent when service status change</strong>
                    </div>
                    <?php } ?>

                     <?php if($notify_config['status'] == '0'){  ?>
                    <div class="alert alert-danger p-3">
                        <strong>email notifications will not be sent when service status change</strong>
                    </div>
                    <?php } ?>
                    <form action="/process/notification/enable-disable" method="post">
                        <?= CSRF::csrfField() ?>
                        <div class="form-group">
                            Enable <input type="radio" name="status" value="1" <?php if($notify_config['status'] == '1'){ echo 'checked'; } ?>>
                        </div>

                        <div class="form-group">
                            Disable <input type="radio" name="status" value="0" <?php if($notify_config['status'] == '0'){ echo 'checked'; } ?>>
                        </div>


                        <div class="form-group mt-2">
                            <input type="submit" value="save" class="btn btn-primary">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-sm-6">
            <div class="card shadow-lg">
                <div class="card-header">Main Receiver</div>
                <div class="card-body">
                    <form action="/process/change-main-notification-receiver" method="POST">
                        <?= CSRF::csrfField() ?>
                        <div class="form-group">
                            <label for="">Email</label>
                            <input type="email" name="main_receiver" value="<?= $notify_config['main_receiver'] ?>" class="form-control" required>
                        </div>
                        <div class="form-group mt-3">
                            <input type="submit" name="change" class="btn btn-primary" value="save">
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <div class="col-sm-6">
            <div class="card shadow-lg">
                <div class="card-header">Other Receivers</div>
                <div class="card-body">
                    <form action="/process/change-cc-receivers" method="POST">
                        <?= CSRF::csrfField() ?>
                        <div class="form-group">
                            <label for="">CC Email </label>
                            <input type="email" name="cc_receiver" class="form-control" id="" value="<?= $notify_config['cc_receiver'] ?>" required>
                        </div>
                        <div class="form-group mt-3">
                            <input type="submit" name="change_username" class="btn btn-primary" value="save">
                        </div>
                    </form>
                </div>
            </div>
        </div>





    </div>


</div>



<?php require_once(__DIR__ . '/../includes/footer.php'); ?>