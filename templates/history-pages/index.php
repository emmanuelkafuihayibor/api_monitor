<?php
require_once(__DIR__ . '/../../src/Controllers/RealMonitoringHistoryController.php');
require_once(__DIR__ . '/../../src/Controllers/ApiServiceController.php');

$real_monitoring_history_controller = new RealMonitoringHistoryController();
$api_service_controller =  new ApiServiceController();

$all_api_services = $api_service_controller->find_all();


// print_r($_SESSION['monitoring_history']);

if (isset($_SESSION['monitoring_history'])) {
    //     $chartData = [
    //     'labels' => ['10:00', '10:05', '10:10', '10:15', '10:20'],
    //     'data' => [120, 150, 110, 350, 180]
    // ];
}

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
                            <select name="api_service_id" id="" class="form-control" required>
                                <option value=""></option>

                                <?php foreach ($all_api_services as $an_api_service): ?>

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



    <?php if (isset($_SESSION['monitoring_history'])) { ?>

        <!-- Top Header & Primary CTA -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 page-title mb-1">History</h1>
                <p class="text-muted small mb-0">Monitoring history of <?= $_SESSION['monitoring_history']['api_service_details']['name'] ?></p>
            </div>
            <a href="/history/export-data/<?= $_SESSION['monitoring_history']['api_service_details']['id'] ?>" class="btn btn-primary btn-add-host">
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
                            <th>Checked At</th>
                            <th>HTTP Code</th>
                            <th>Response Time</th>
                            <th>Status</th>
                            <th>Message</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $statuschartData['labels'] = ['ONLINE', 'SLOW', 'FAILED'];
                        $statuschartData['data'] = [0, 0, 0];
                        ?>
                        <?php foreach ($_SESSION['monitoring_history']['hist'] as $a_hist): ?>
                            <?php

                            $checked_at = htmlspecialchars($a_hist['checked_at'] ?? '', ENT_QUOTES, 'UTF-8');
                            $http_code = htmlspecialchars($a_hist['http_code'] ?? '', ENT_QUOTES, 'UTF-8');
                            $response_time_ms = ($a_hist['response_time_ms']);
                            $status = $a_hist['status'];
                            $message = $a_hist['message'];

                            $chartData['labels'][] = $checked_at;
                            $chartData['data'][] = $response_time_ms;


                            if ($status == 'ONLINE') {
                                $statuschartData['data'][0] = $statuschartData['data'][0] + 1;
                            }

                            if ($status == 'SLOW') {

                                $statuschartData['data'][1] = $statuschartData['data'][1] + 1;
                            
                            }


                            if ($status == 'FAILED') {
                                $statuschartData['data'][2] = $statuschartData['data'][2] + 1;
                            }


                            ?>
                            <tr>
                                <td class="fw-semibold text-dark text-nowrap"><?= $checked_at ?></td>


                                <td>
                                    <code><?= $http_code ?></code>
                                </td>

                                <td>
                                    <?= $response_time_ms ?>
                                </td>



                                <td>
                                    <span>
                                        <?= $status ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="endpoint-url"><?= $message ?></span>
                                </td>

                                <td class="text-end">

                                    <div class="action-group">
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#view-modal<?= $a_hist['id'] ?>" class="btn btn-sm btn-outline-primary action-btn">view</a>
                                    </div>


                                    <!-- VIEW MODAL STARTS HERE -->

                                    <div class="modal fade" id="view-modal<?= $a_hist['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="staticBackdropLabel"><?= $_SESSION['monitoring_history']['api_service_details']['name'] ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body" style="text-align: left;">
                                                        
                                                <div class="row">
                                                    <div class="col-sm-4">
                                                        <div class="alert alert-<?= $a_hist['status'] == 'ONLINE' ? 'success' : ($a_hist['status'] == 'SLOW' ? 'warning' : 'danger') ?>">STATUS : <?= $a_hist['status'] ?></div>
                                                    </div>

                                                    <div class="col-sm-4">
                                                        <div class="alert alert-secondary">HTTP CODE : <?= $a_hist['http_code'] ?></div>
                                                    </div>
                                                         

                                                     <div class="col-sm-4">
                                                        <div class="alert alert-info">RESPONSE TIME (MS) : <?= $a_hist['response_time_ms'] ?></div>
                                                    </div>
                                                </div>


                                                <div class="row p-2">
                                                    <div class="col-sm-12 alert-secondary p-3">
                                                        <div>
                                                            <strong>Message</strong>
                                                        </div>
                                                        <article>
                                                          <?= $a_hist['message'] ?>
                                                        </article>
                                                    </div>
                                                </div>


                                                 <div class="row p-2">
                                                    <div class="col-sm-12 alert-secondary p-3">
                                                        <div>
                                                            <strong>Value Checks</strong>
                                                        </div>
                                                        <article>
                                                          <?= $a_hist['value_exists'] ?>
                                                        </article>
                                                    </div>
                                                </div>


                                                 <div class="row p-2">
                                                    <div class="col-sm-12 alert-secondary p-3">
                                                        <div>
                                                            <strong>Response Body</strong>
                                                        </div>
                                                        <article>
                                                          <?= $a_hist['response_body'] ?>
                                                        </article>
                                                    </div>
                                                </div>

                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>



                                    <!-- VIEW MODAL ENDS HERE -->

                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>


        <div class="row mt-3">
            <div class="col-sm-6">
                <div class="card">
                    <div class="card-header">Response Time(ms) VS Time</div>
                    <div class="card-body" style="height: 450px;">
                        <canvas id="responseTimeChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-sm-6">
                <div class="card">
                    <div class="card-header">Status Frequency Chart</div>
                    <div class="card-body" style="height: 450px;">
                        <canvas id="statusTimeChart"></canvas>
                    </div>
                </div>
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
                searchPlaceholder: 'Search history...',
                emptyTable: 'No history available.'
            }
        });
    });
</script>



<script>
    document.addEventListener('DOMContentLoaded', function() {

        const chartLabels = <?= json_encode($chartData['labels']) ?>;
        const chartData = <?= json_encode($chartData['data']) ?>;

        const ctx = document.getElementById('responseTimeChart');

        new Chart(ctx, {
            type: 'line',

            data: {
                labels: chartLabels,

                datasets: [{
                    label: 'Response Time (ms)',
                    data: chartData,
                    borderColor: '#4F46E5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    borderWidth: 2,
                    pointRadius: 3,
                    fill: true,
                    tension: 0.3
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Response Time (ms)'
                        }
                    }
                }
            }
        });

    });
</script>



<script>
    document.addEventListener('DOMContentLoaded', function() {

        const chartLabels = <?= json_encode($statuschartData['labels']) ?>;
        const chartData = <?= json_encode($statuschartData['data']) ?>;

        const ctx = document.getElementById('statusTimeChart');

        new Chart(ctx, {
            type: 'bar',

            data: {
                labels: chartLabels,

                datasets: [{
                    label: 'Status',
                    data: chartData,
                    borderColor: '#4F46E5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    borderWidth: 2,
                    pointRadius: 3,
                    fill: true,
                    tension: 0.3
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Frequency'
                        }
                    }
                }
            }
        });

    });
</script>


<?php require_once(__DIR__ . '/../includes/footer.php'); ?>