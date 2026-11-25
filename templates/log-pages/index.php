<?php
 require_once(__DIR__ . '/../includes/header.php');
 require_once(__DIR__.'/../../src/Controllers/CronJobLogController.php');
 require_once(__DIR__.'/../../src/Controllers/ApiServiceController.php');
?>
<?php 
$cron_job_log_controller = new CronJobLogController();
$api_service_controller = new ApiServiceController();

$all_cron_job_logs = $cron_job_log_controller->getAllCronLogs();
$all_totals = $cron_job_log_controller->get_all_totals();
$average_run_time = $cron_job_log_controller->get_average_run_time();

$all_api_services = $api_service_controller->find_all();
// print_r($all_totals);
// die();

$chart['labels'] = ['ONLINE', 'SLOW', 'FAILED'];
$chart['data'] = [$all_totals['total_online'], $all_totals['total_slow'], $all_totals['total_failed']];
?>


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


<div class="row container mb-5 mt-3" style="margin-left:200px;">

  <!-- Top Header & Primary CTA -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 page-title mb-1">Cron Job Logs</h1>
                <p class="text-muted small mb-0">Cron job logs of all services</p>
            </div>
        
        </div>

    <div class="row mt-1">
        <div class="col-sm-3 mt-3">
            <div class="card shadow-lg">
                <div class="card-header">Cron Executions</div>
                <div class="card-body">
                    <div class="text-center fw-bold" style="font-size: 54px;"><?= $all_totals['total_run'] ?></div>
                </div>
                <div class="card-footer">All cron runs</div>
            </div>
        </div>


        <div class="col-sm-3 mt-3">
            <div class="card shadow-lg">
                <div class="card-header">Online Checks</div>
                <div class="card-body">
                    <div class="text-center fw-bold" style="font-size: 54px;"><?= $all_totals['total_online'] ?></div>
                </div>
                <div class="card-footer">Fully active</div>
            </div>
        </div>


        <div class="col-sm-3 mt-3">
            <div class="card shadow-lg">
                <div class="card-header">Slow Responses</div>
                <div class="card-body">
                    <div class="text-center fw-bold" style="font-size: 54px;"><?= $all_totals['total_slow'] ?></div>
                </div>
                <div class="card-footer">Exceeded latency threshold</div>
            </div>
        </div>



        <div class="col-sm-3 mt-3">
            <div class="card shadow-lg">
                <div class="card-header">Failed Checks</div>
                <div class="card-body">
                    <div class="text-center fw-bold" style="font-size: 54px;"><?= $all_totals['total_failed'] ?></div>
                </div>
                <div class="card-footer">Timeouts & HTTP errors</div>
            </div>
        </div>

        <div class="col-sm-3 mt-3">
            <div class="card shadow-lg">
                <div class="card-header">Avg. Response Time</div>
                <div class="card-body">
                    <div class="text-center fw-bold" style="font-size: 54px;"><?= $average_run_time ?></div>
                </div>

                <div class="card-footer">Across all API calls</div>
            </div>
        </div>

        <div class="col-sm-9 mt-3">
            <div class="card shadow-lg">
                <div class="card-header">Online, Slow & Failed Chart</div>
                <div class="card-body">
                    <div class="card-body" style="height: 180px;">
                        <canvas id="online-slow-failed-chart"></canvas>
                    </div>
                </div>

                <div class="card-footer">Across all API calls</div>
            </div>
        </div>


    </div>






    <div class="row mt-5">
        <div class="col-sm-12">
            <div class="card shadow-lg">
                <div class="card-header">Monitored API Service</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="monitored-api-services-table" class="table table-over table-strip text-center">
                            <thead>
                                <tr>
                                    <th>Service Name</th>
                                    <th>Service ID</th>
                                    <th>Target Endpoint/Notes</th>
                                    <th>Checks</th>
                                    <th>Online</th>
                                    <th>Slow</th>
                                    <th>Failed</th>
                                    <th>Avg. Response Time</th>
                                    <th>Reliability</th>
                                </tr>
                            </thead>
                            <tbody>

                             <?php foreach($all_api_services as $key=>$an_api_service): ?>
                                <?php
                                    
                                    $rec = $cron_job_log_controller->get_monitored_service_data($an_api_service['id']);
                                    
                                    ?>
                                <tr>
                                    <td><?= $an_api_service['name'] ?></td>
                                    <td><?= $an_api_service['id'] ?></td>
                                    <td><code><?= $an_api_service['value_exists'] != "" ? $an_api_service['value_exists'] : 'No value checks configured'  ?></code></td>
                                    <td class="fw-bold"><?= $rec['checks'] ?></td>
                                    <td class="text-success fw-bold"> <?= $rec['online'] ?> </td>
                                    <td class="text-warning fw-bold"> <?= $rec['slow'] ?> </td>
                                    <td class="text-danger fw-bold"> <?= $rec['failed'] ?> </td>
                                    <td> <?= $rec['average_response_time'] ?> </td>
                                    <td> 
                                      <div class="progress">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="<?= $rec['online'] ?>" aria-valuemin="0" aria-valuemax="<?= $rec['checks'] ?>" style="width: <?= $rec['reliability'] ?>%; background-color:<?= $rec['reliability'] >= 80 ? 'green' : ($rec['reliability'] >= 50 ? '#cda508' : 'red') ?>;"> <span bg-light><?= $rec['reliability'] .'%' ?></span> </div>
                                      </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

     <div class="row mt-5">
        <div class="col-sm-12">
            <div class="card shadow-lg">
                <div class="card-header">Cron Run Timeline (<?= count($all_cron_job_logs) ?>)</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="cron-logs-table" class="table table-over table-strip text-center">
                            <thead>
                                <tr>
                                    <th>Run</th>
                                    <th>API Service Name</th>
                                    <th>API Service ID</th>
                                    <th>Status</th>
                                    <th>HTTP Code</th>
                                    <th>Response Time(ms)</th>
                                    <th>Message</th>
                                    <th>Value Checked</th>
                                    <th>Action</th>
                                </tr>
                                
                            </thead>
                            <tbody>
                                <?php foreach($all_cron_job_logs as $a_log): ?>
                                <tr>
                                    <td><?= $a_log['run_num'] ?></td>
                                    <td><?= $a_log['api_name'] ?></td>
                                    <td><?= $a_log['api_service_id'] ?></td>
                                    <td> <span class="bg-<?= $a_log['status'] == 'ONLINE' ? 'success' : ($a_log['status'] == 'SLOW' ? 'warning' : 'danger') ?> p-2 text-light fw-bold" style="border-radius:5px;"><?= $a_log['status'] ?></span>  </td>
                                    <td> <?= $a_log['http_code'] ?> </td>
                                    <td> <?= $a_log['response_time_ms'] ?> </td>
                                    <td> <code><?= $a_log['message'] ?></code> </td>
                                    <td> <code><?= $a_log['value_exists'] ?></code> </td>
                                    <td> <a href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop<?= $a_log['id'] ?>" class="btn btn-outline-primary">view</a> </td>
                                </tr>

                                <!-- MODAL STARTS -->

                        
                                
                                <!-- Modal -->
                                <div class="modal fade" id="staticBackdrop<?= $a_log['id'] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                  <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title" id="staticBackdropLabel">Cron Run #<?= $a_log['run_num'].' ('. $a_log['api_name'] .') '  ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                      </div>
                                      <div class="modal-body">
                                        <div class="row container-fluid">

                                           <div class="col-sm-4 mt-3">
                                             <div class="card">
                                                <div class="card-header">Status</div>
                                                <div class="card-body text-center">
                                                    <?= $a_log['status'] ?>
                                                </div>
                                             </div>  
                                           </div>

                                           <div class="col-sm-4 mt-3">
                                             <div class="card">
                                                <div class="card-header">Response Time(ms)</div>
                                                <div class="card-body text-center">
                                                    <?= $a_log['response_time_ms'] ?>
                                                </div>
                                             </div>  
                                           </div>


                                           <div class="col-sm-4 mt-3">
                                             <div class="card">
                                                <div class="card-header">HTTP Code</div>
                                                <div class="card-body text-center">
                                                    <?= $a_log['http_code'] ?>
                                                </div>
                                             </div>  
                                           </div>



                                           <div class="col-sm-12 mt-3">
                                             <div class="card">
                                                <div class="card-header">Message</div>
                                                <div class="card-body text-center">
                                                    <div>
                                                        <code>
                                                            <?= $a_log['message'] ?>
                                                        </code>
                                                    </div>
                                                </div>
                                             </div>  
                                           </div>

                                           <div class="col-sm-12 mt-3">
                                             <div class="card">
                                                <div class="card-header">Value Check</div>
                                                <div class="card-body text-center">
                                                    <div>
                                                        <code><?= $a_log['value_exists'] ?></code>
                                                    </div>
                                                </div>
                                             </div>  
                                           </div>

                                           <div class="col-sm-12 mt-3">
                                             <div class="card">
                                                <div class="card-header">Response Body</div>
                                                <div class="card-body text-center">
                                                    <div style="height: 350px; overflow:auto;">
                                                        <code>
                                                            <?= $a_log['response_body'] ?>
                                                        </code>
                                                    </div>
                                                </div>
                                             </div>  
                                           </div>


                                            <div class="col-sm-12 mt-3">
                                             <div class="card">
                                                <div class="card-header">Error</div>
                                                <div class="card-body text-center">
                                                   <div>
                                                     <code>
                                                         <?= $a_log['error_message']?? 'no errors reported' ?>
                                                     </code>
                                                   </div>
                                                </div>
                                             </div>  
                                           </div>














                                        </div>
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <!-- MODAL ENDS -->

                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>















</div>




<script>
    document.addEventListener('DOMContentLoaded', function() {
        new DataTable('#monitored-api-services-table', {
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
                // targets: 10
            }],
            language: {
                searchPlaceholder: 'Search monitored service...',
                emptyTable: 'No monitored service available.'
            }
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        new DataTable('#cron-logs-table', {
            responsive: false,
            autoWidth: false,
            scrollX: false,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [
                [0, 'desc']
            ],
            columnDefs: [{
                searchable: false,
                orderable: false,
                // targets: 10
            }],
            language: {
                searchPlaceholder: 'Search cron log...',
                emptyTable: 'No cron log available.'
            }
        });
    });
</script>



<script>
    document.addEventListener('DOMContentLoaded', function() {

        const chartLabels = <?= json_encode($chart['labels']) ?>;
        const chartData = <?= json_encode($chart['data']) ?>;

        const ctx = document.getElementById('online-slow-failed-chart');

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