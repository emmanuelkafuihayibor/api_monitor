<?php
require_once(__DIR__ . '/../auth-pages/includes/header.php');
require_once(__DIR__ . '/../../src/Core/CSRF.php');

$api_services = [
    ['name' => 'Service 1', 'status' => 'up', 'response_time' => '120ms', 'received_code' => 200, 'expected_code' => 200, 'date' => '2024-06-01'],
    ['name' => 'Service 2', 'status' => 'down', 'response_time' => 'N/A', 'received_code' => 500, 'expected_code' => 200, 'date' => '2024-06-01'],
    ['name' => 'Service 3', 'status' => 'up', 'response_time' => '95ms', 'received_code' => 200, 'expected_code' => 200, 'date' => '2024-06-01'],
];
?>




<div class="row container-fluid">
    <div class="col-sm-1"></div>
    <div class="10">
        <div class="card mt-5" style="box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px;">
            <div class="card-header">
                <h3>Public Status Viewing | API Monitoring System</h3>
                <div class="row">
                    <div class="col-sm-6">
                        <a href="/login" class="btn btn-outline-primary mt-3">Login</a>

                    </div>
                </div>
            </div>
            <div class="card-body">

                <main class="container-fluid py-4 px-3 px-lg-4">

                 <div class="row mb-3 mt-2">
                    <div class="col-sm-3">
                        <div class="card">
                             <div class="card-header">ONLINE</div>
                              <div class="card-body">
                                 <?=  21 ?>
                              </div>
                        </div>    
                    </div>

                    <div class="col-sm-3">
                        <div class="card">
                             <div class="card-header">SLOW</div>
                                    <div class="card-body">
                                 <?=  21 ?>
                              </div>
                        </div>    
                    </div>

                    <div class="col-sm-3">
                        <div class="card">
                             <div class="card-header">UNKNOWN</div>
                                      <div class="card-body">
                                 <?=  21 ?>
                              </div>
                        </div>    
                    </div>

                    <div class="col-sm-3">
                        <div class="card">
                             <div class="card-header">FAILED</div>
                                      <div class="card-body">
                                 <?=  21 ?>
                              </div>
                        </div>    
                    </div>
                 </div>
                

                    <div class="table-responsive bg-white border rounded">
                        <table id="service-status-table" class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Service</th>
                                    <th>Status</th>
                                    <th>Response Time</th>
                                    <th>Received Code</th>
                                    <th>Expected Code</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($api_services as $a_service): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($a_service['name']) ?></td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars(ucwords(str_replace('_', ' ', $a_service['status']))) ?></span></td>
                                        <td><?= htmlspecialchars($a_service['response_time']) ?></td>
                                        <td><?= htmlspecialchars($a_service['received_code']) ?></td>
                                        <td><?= htmlspecialchars($a_service['expected_code']) ?></td>
                                        <td><?= htmlspecialchars($a_service['date']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </main>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        new DataTable('#my-loans-table', {
                            responsive: true,
                            pageLength: 10,
                            lengthMenu: [5, 10, 25, 50],
                            order: [
                                [3, 'desc']
                            ],
                            columnDefs: [{
                                searchable: false,
                                orderable: false,
                                targets: 4
                            }],
                            language: {
                                searchPlaceholder: 'Search my loans...',
                                emptyTable: 'You have not submitted any loan requests.'
                            }
                        });
                    });
                </script>

            </div>
        </div>
    </div>
    <div class="col-sm-1"></div>
</div>




<script>
    document.addEventListener('DOMContentLoaded', function () {
        new DataTable('#service-status-table', {
            responsive: true,
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[3, 'desc']],
            columnDefs: [{ searchable: false, orderable: false, targets: 5}],
            language: {
                searchPlaceholder: 'Search api service...',
                emptyTable: 'no api services history available.'
            }
        });
    });
</script>

<?php require_once(__DIR__ . '/../auth-pages/includes/footer.php'); ?>