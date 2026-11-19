<?php require_once(__DIR__ . '/../includes/header.php'); ?>
<?php require_once(__DIR__ . '/../../src/Controllers/HostController.php'); ?>

<?php
$host_controller = new HostController();
 $host_id = filter_var($host_id ?? null, FILTER_VALIDATE_INT);
 $found_host = $host_controller->find_by_id($host_id);

 if(!isset($found_host[0])){
    redirect('/hosts/manage');
 }else{
    $found_host = $found_host[0];
 }

//  print_r($found_host);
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
            <h1 class="h4 page-title mb-1">Edit Host</h1>
        
            <p class="text-muted small mb-0">Edit a host configuration for monitoring</p>
        </div>
        <a href="/hosts/manage" class="btn-back-link">
            <i class="bi bi-arrow-left"></i>
            Back to Hosts
        </a>
    </div>

    <!-- Main Form Card -->
    <div class="service-form-card">
        <form action="/process/hosts/edit" method="POST">
            <?= CSRF::csrfField() ?>
            <input type="hidden" name="host_id" value="<?= $host_id ?>">
            <div class="service-form-body">

                <!-- Section 1: Service Identity -->
                <div class="section-heading">Host Details</div>
                <div class="row g-4 mb-4">
                    <div class="col-12 col-md-6">
                        <label for="host-name" class="form-label">Host Name <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control"
                            id="host-name"
                            name="host_name"
                            value="<?= $found_host['host_name'] ?>"
                            placeholder="e.g., google.com"
                            >
                        <div class="field-hint">A hostname that an API Service will make request through.</div>
                        <?php if (isset($_SESSION['errors']['host_name'])): ?>
                            <div class="invalid-feedback">
                                <?= htmlspecialchars($_SESSION['errors']['host_name']) ?>
                            </div>
                            <?php unset($_SESSION['errors']['host_name']); ?>
                        <?php endif; ?>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="allowed-http-types" class="form-label">Allowed HTTP (Type) <span class="text-danger">*</span></label>
                        <select class="form-select" id="allowed-http-types" name="allowed_http">
                            <option value="" selected disabled>Select allowed HTTP</option>
                            <option <?php if($found_host['allowed_http'] == 'HTTP'){ echo 'selected'; } ?> value="HTTP">HTTP</option>
                            <option <?php if($found_host['allowed_http'] == 'HTTPS'){ echo 'selected'; } ?> value="HTTPS">HTTPS</option>
                            <option <?php if($found_host['allowed_http'] == 'BOTH'){ echo 'selected'; } ?> value="BOTH">BOTH</option>
                        </select>
                        <div class="field-hint">The allowed HTTP type that an API Service will make</div>
                        <?php if (isset($_SESSION['errors']['allowed_http'])): ?>
                            <div class="invalid-feedback">
                                <?= htmlspecialchars($_SESSION['errors']['allowed_http']) ?>
                            </div>
                            <?php unset($_SESSION['errors']['allowed_http']); ?>
                        <?php endif; ?>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="service-description" class="form-label">Ports</label>
                        <textarea
                            class="form-control"
                            id="service-description"
                            name="ports"
                            rows="2"
                            placeholder="Optional: Specify allowed ports separated by commas (e.g., 80, 443, 8080)"><?php
                                if(!json_decode($found_host['ports']) == ""){
                                    echo json_decode($found_host["ports"]);
                                }
                            ?></textarea>
                        <div class="field-hint">The allowed ports for this host</div>

                    </div>



                    <div class="col-12 col-md-6">
                        <label for="allow-loopback" class="form-label">Allow Loopback</label>
                        <div class="form-group">
                            YES <input type="radio" <?php if($found_host['allow_loop_back'] == '1'){ echo 'checked'; } ?> class="mt-3" id="allow-loopback" name="loopback" value="1">

                            NO <input type="radio" <?php if($found_host['allow_loop_back'] == '0'){ echo 'checked'; } ?> class="mt-3" name="loopback" value="0">
                        </div>
                        <div class="field-hint">Allow requests to loopback addresses</div>

                    </div>


                </div>



            </div>

            <!-- Form Actions -->
            <div class="form-footer-bar">

                <button type="submit" name="update_host" class="btn btn-success btn-save-modern">
                    Save Host
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once(__DIR__ . '/../includes/footer.php'); ?>