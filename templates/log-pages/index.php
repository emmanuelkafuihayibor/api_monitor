<?php
declare(strict_types=1);

/**
 * Cron Monitor Log Viewer (Bootstrap 5 - Light Theme)
 * Parses `cron_2.log` (and falls back to `cron.log` if needed), supporting
 * `[api_service_name] => ...`, ANSI color codes, PHP errors, and nested
 * `print_r` Array outputs from scheduled API checks.
 */

$candidateFiles = [
    __DIR__ . '/../../logs/cron.log',
];

$logFile = $candidateFiles[0];
foreach ($candidateFiles as $candidate) {
    if (is_readable($candidate) && filesize($candidate) > 0) {
        $logFile = $candidate;
        break;
    }
}

$rawContent = is_readable($logFile) ? (string) file_get_contents($logFile) : '';

/**
 * Strip ANSI escape sequences and bracketed color codes like [32m or \x1b[0m
 */
function stripAnsiCodes(string $text): string
{
    $text = preg_replace('/\x1b\[[0-9;]*m/', '', $text) ?? $text;
    $text = preg_replace('/\[[0-9;]{1,3}m/', '', $text) ?? $text;
    return $text;
}

/**
 * Parse raw log content into structured cron runs, API check entries, and PHP errors.
 */
function parseCronLog(string $raw): array
{
    $clean = stripAnsiCodes($raw);
    $clean = str_replace(["\r\n", "\r"], "\n", $clean);

    // Extract standalone PHP errors with surrounding context
    $allPhpErrors = [];
    if (preg_match_all('/^PHP (Parse|Fatal|Warning|Notice) error:\s*(.+)$/m', $clean, $errMatches, PREG_OFFSET_CAPTURE)) {
        foreach ($errMatches[0] as $idx => $fullMatch) {
            $offset = $fullMatch[1];
            $lineNo = substr_count(substr($clean, 0, $offset), "\n") + 1;
            $errType = $errMatches[1][$idx][0];
            $errDetail = trim($errMatches[2][$idx][0]);

            $file = null;
            $errLine = null;
            if (preg_match('/^(.*?)\s+in\s+(.+?)\s+on\s+line\s+(\d+)$/', $errDetail, $parts)) {
                $message = trim($parts[1]);
                $file = trim($parts[2]);
                $errLine = (int) $parts[3];
            } else {
                $message = $errDetail;
            }

            $allPhpErrors[] = [
                'log_line' => $lineNo,
                'type'     => $errType,
                'message'  => $message,
                'file'     => $file,
                'line'     => $errLine,
                'raw'      => trim($fullMatch[0]),
            ];
        }
    }

    // Split into DUE TASKS: (N)! blocks
    $pattern = '/DUE TASKS:\s*\((\d+)\)!/';
    $matches = [];
    preg_match_all($pattern, $clean, $matches, PREG_OFFSET_CAPTURE);

    $runs = [];
    $totalMatches = count($matches[0]);

    for ($i = 0; $i < $totalMatches; $i++) {
        $markerText = $matches[0][$i][0];
        $markerOffset = $matches[0][$i][1];
        $dueCount = (int) $matches[1][$i][0];

        $chunkStart = $markerOffset + strlen($markerText);
        $chunkEnd = ($i + 1 < $totalMatches) ? $matches[0][$i + 1][1] : strlen($clean);
        $chunk = substr($clean, $chunkStart, $chunkEnd - $chunkStart);

        $runLine = substr_count(substr($clean, 0, $markerOffset), "\n") + 1;

        // Detect any PHP errors occurring within this run chunk
        $runErrors = [];
        if (preg_match_all('/^PHP (Parse|Fatal|Warning|Notice) error:\s*(.+)$/m', $chunk, $rErrMatches)) {
            foreach ($rErrMatches[0] as $rIdx => $rFull) {
                $runErrors[] = [
                    'type'    => $rErrMatches[1][$rIdx],
                    'message' => trim($rErrMatches[2][$rIdx]),
                    'raw'     => trim($rFull),
                ];
            }
        }

        // Extract individual API service entries inside the run chunk.
        // Supports entries starting with [api_service_name] => ... or [api_service_id] => ...
        $entries = [];
        preg_match_all('/(?:^|\n)[ \t]*(?:\[api_service_name\]\s*=>[^\n]*\n[ \t]*)?\[api_service_id\]\s*=>\s*(\d+)/', $chunk, $idMatches, PREG_OFFSET_CAPTURE);

        $idCount = count($idMatches[0]);
        for ($j = 0; $j < $idCount; $j++) {
            $eStart = $idMatches[0][$j][1];
            $eEnd = ($j + 1 < $idCount) ? $idMatches[0][$j + 1][1] : strlen($chunk);
            $eblock = substr($chunk, $eStart, $eEnd - $eStart);

            $serviceId = (int) $idMatches[1][$j][0];

            $serviceName = '';
            if (preg_match('/\[api_service_name\]\s*=>\s*([^\n]+)/', $eblock, $mName)) {
                $serviceName = trim($mName[1]);
            }

            $status = 'UNKNOWN';
            if (preg_match('/\[status\]\s*=>\s*([^\n]+)/', $eblock, $mStatus)) {
                $status = strtoupper(trim($mStatus[1]));
            }

            $httpCode = 0;
            if (preg_match('/\[http_code\]\s*=>\s*(-?\d+)/', $eblock, $mHttp)) {
                $httpCode = (int) $mHttp[1];
            }

            $responseTimeMs = 0.0;
            if (preg_match('/\[response_time_ms\]\s*=>\s*([0-9.]+)/', $eblock, $mRt)) {
                $responseTimeMs = (float) $mRt[1];
            }

            $message = '';
            if (preg_match('/\[message\]\s*=>\s*([^\n]+)/', $eblock, $mMsg)) {
                $message = trim($mMsg[1]);
            }

            // Extract URL if embedded inside cURL message like [URL: https://...]
            $url = null;
            if (preg_match('/\[URL:\s*([^\]]+)\]/', $message, $mUrl)) {
                $url = trim($mUrl[1]);
            }

            // Extract threshold if mentioned in message like (threshold: 500 ms)
            $thresholdMs = null;
            if (preg_match('/\(threshold:\s*([0-9.]+)\s*ms\)/i', $message, $mThresh)) {
                $thresholdMs = (float) $mThresh[1];
            }

            // Extract response_body up to [value_exists] =>
            $responseBody = '';
            $valueChecksRaw = '';
            if (preg_match('/\[response_body\]\s*=>\s*(.*?)(?=\[value_exists\]\s*=>)/s', $eblock, $mBody)) {
                $responseBody = trim($mBody[1]);
            }
            if (preg_match('/\[value_exists\]\s*=>\s*(.*)$/s', $eblock, $mVe)) {
                $valueChecksRaw = trim($mVe[1]);
                // Trim trailing closing array parentheses from outer print_r structures
                $valueChecksRaw = preg_replace('/(\n\s*\))+\s*$/', '', $valueChecksRaw) ?? $valueChecksRaw;
                $valueChecksRaw = trim($valueChecksRaw);
            }

            // Attempt pretty JSON decode if response_body looks like JSON
            $decodedJson = null;
            $isJson = false;
            if ($responseBody !== '' && ($responseBody[0] === '{' || $responseBody[0] === '[')) {
                $decoded = json_decode($responseBody, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $isJson = true;
                    $decodedJson = $decoded;
                }
            }

            // Parse value_exists into structured items when possible
            $valueCheckItems = [];
            if (preg_match_all('/\[\s*([^\]]+?)\s*\]\s*=>\s*([^\n\r]+)/', $valueChecksRaw, $vePairs, PREG_SET_ORDER)) {
                foreach ($vePairs as $pair) {
                    $k = trim($pair[1]);
                    $v = trim($pair[2]);
                    if ($v !== 'Array') {
                        $valueCheckItems[] = ['key' => $k, 'value' => $v];
                    }
                }
            }

            $entries[] = [
                'run_number'        => $i + 1,
                'api_service_id'    => $serviceId,
                'api_service_name'  => $serviceName,
                'status'            => $status,
                'http_code'         => $httpCode,
                'response_time_ms'  => $responseTimeMs,
                'threshold_ms'      => $thresholdMs,
                'message'           => $message,
                'url'               => $url,
                'response_body'     => $responseBody,
                'is_json'           => $isJson,
                'decoded_json'      => $decodedJson,
                'value_checks_raw'  => $valueChecksRaw,
                'value_check_items' => $valueCheckItems,
            ];
        }

        $runs[] = [
            'run_number' => $i + 1,
            'log_line'   => $runLine,
            'due_tasks'  => $dueCount,
            'entries'    => $entries,
            'errors'     => $runErrors,
            'is_empty'   => ($dueCount === 0 && count($entries) === 0),
            'is_partial' => ($dueCount > 0 && count($entries) < $dueCount),
        ];
    }

    return [
        'runs'       => $runs,
        'php_errors' => $allPhpErrors,
    ];
}

$parsed = parseCronLog($rawContent);
$runs = $parsed['runs'];
$phpErrors = $parsed['php_errors'];

// Build canonical service name lookup from explicit api_service_name fields in the log
$knownServiceNames = [];
foreach ($runs as $run) {
    foreach ($run['entries'] as $entry) {
        $sid = $entry['api_service_id'];
        $sname = trim($entry['api_service_name']);
        if ($sname !== '' && !isset($knownServiceNames[$sid])) {
            $knownServiceNames[$sid] = $sname;
        }
    }
}

function resolveServiceName(int $serviceId, string $entryName, array $knownNames): string
{
    $trimmed = trim($entryName);
    if ($trimmed !== '') {
        return $trimmed;
    }
    if (!empty($knownNames[$serviceId])) {
        return $knownNames[$serviceId];
    }
    return 'API #' . $serviceId;
}

// Flatten all entries and compute aggregate metrics
$allEntries = [];
$serviceStats = [];
$statusCounts = [
    'ONLINE' => 0,
    'SLOW'   => 0,
    'FAILED' => 0,
    'OTHER'  => 0,
];
$totalResponseMs = 0.0;
$emptyRunCount = 0;

foreach ($runs as $run) {
    if ($run['is_empty']) {
        $emptyRunCount++;
    }
    foreach ($run['entries'] as $entry) {
        $sid = $entry['api_service_id'];
        $resolvedName = resolveServiceName($sid, $entry['api_service_name'], $knownServiceNames);
        $entry['resolved_service_name'] = $resolvedName;
        $allEntries[] = $entry;
        $totalResponseMs += $entry['response_time_ms'];

        $st = $entry['status'];
        if (isset($statusCounts[$st])) {
            $statusCounts[$st]++;
        } else {
            $statusCounts['OTHER']++;
        }

        if (!isset($serviceStats[$sid])) {
            $serviceStats[$sid] = [
                'service_id'   => $sid,
                'service_name' => $resolvedName,
                'total'        => 0,
                'online'       => 0,
                'slow'         => 0,
                'failed'       => 0,
                'sum_ms'       => 0.0,
                'max_ms'       => 0.0,
                'min_ms'       => null,
                'urls'         => [],
            ];
        } elseif ($serviceStats[$sid]['service_name'] === ('API #' . $sid) && $resolvedName !== ('API #' . $sid)) {
            $serviceStats[$sid]['service_name'] = $resolvedName;
        }

        $serviceStats[$sid]['total']++;
        if ($st === 'ONLINE') $serviceStats[$sid]['online']++;
        elseif ($st === 'SLOW') $serviceStats[$sid]['slow']++;
        elseif ($st === 'FAILED') $serviceStats[$sid]['failed']++;

        $ms = $entry['response_time_ms'];
        $serviceStats[$sid]['sum_ms'] += $ms;
        if ($ms > $serviceStats[$sid]['max_ms']) {
            $serviceStats[$sid]['max_ms'] = $ms;
        }
        if ($serviceStats[$sid]['min_ms'] === null || $ms < $serviceStats[$sid]['min_ms']) {
            $serviceStats[$sid]['min_ms'] = $ms;
        }
        if (!empty($entry['url']) && !in_array($entry['url'], $serviceStats[$sid]['urls'], true)) {
            $serviceStats[$sid]['urls'][] = $entry['url'];
        }
    }
}

ksort($serviceStats);

$totalRuns = count($runs);
$totalChecks = count($allEntries);
$avgResponseMs = $totalChecks > 0 ? ($totalResponseMs / $totalChecks) : 0.0;

// Filter parameters (via GET for shareable/bookmarkable views, plus live JS filtering)
$filterStatus = strtoupper(trim((string) ($_GET['status'] ?? 'ALL')));
$filterService = trim((string) ($_GET['service'] ?? 'ALL'));
$filterRun = trim((string) ($_GET['run'] ?? 'ALL'));
$filterSearch = trim((string) ($_GET['q'] ?? ''));

function statusBadgeHtml(string $status): string
{
    return match ($status) {
        'ONLINE' => '<span class="badge rounded-pill text-bg-success px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i>ONLINE</span>',
        'SLOW'   => '<span class="badge rounded-pill text-bg-warning text-dark px-2 py-1"><i class="bi bi-exclamation-triangle-fill me-1"></i>SLOW</span>',
        'FAILED' => '<span class="badge rounded-pill text-bg-danger px-2 py-1"><i class="bi bi-x-circle-fill me-1"></i>FAILED</span>',
        default  => '<span class="badge rounded-pill text-bg-secondary px-2 py-1">' . htmlspecialchars($status, ENT_QUOTES, 'UTF-8') . '</span>',
    };
}

function httpBadgeHtml(int $code): string
{
    if ($code === 200) {
        return '<span class="badge bg-success-subtle text-success-emphasis border border-success-subtle font-monospace">HTTP 200</span>';
    }
    if ($code >= 500) {
        return '<span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle font-monospace">HTTP ' . $code . '</span>';
    }
    if ($code === 0) {
        return '<span class="badge bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle font-monospace">HTTP 0</span>';
    }
    return '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle font-monospace">HTTP ' . $code . '</span>';
}

function h(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>




<!-- Top Navigation Bar -->
<?php require_once(__DIR__.'/../includes/header.php'); ?>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

 <style>
        :root {
            --app-bg: #f8fafc;
            --card-border: #e2e8f0;
            --surface-subtle: #f1f5f9;
        }
        body {
            background-color: var(--app-bg);
            color: #1e293b;
            font-size: 0.92rem;
        }
        .navbar-brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background-color: #e0e7ff;
            color: #3730a3;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
        .card {
            border-color: var(--card-border);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .kpi-card {
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        .kpi-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.06);
        }
        .kpi-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 0.82rem;
        }
        .payload-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.375rem;
            padding: 0.75rem;
            max-height: 260px;
            overflow: auto;
            white-space: pre-wrap;
            word-break: break-word;
            color: #0f172a;
        }
        .table th {
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            background-color: #f8fafc;
            border-bottom-width: 1px;
            white-space: nowrap;
        }
        .table td {
            vertical-align: middle;
        }
        .run-accordion .accordion-button {
            background-color: #ffffff;
            color: #1e293b;
            box-shadow: none;
        }
        .run-accordion .accordion-button:not(.collapsed) {
            background-color: #f8fafc;
            color: #0f172a;
            border-bottom: 1px solid #e2e8f0;
        }
        .latency-bar {
            height: 6px;
            border-radius: 999px;
            background-color: #e2e8f0;
            overflow: hidden;
            width: 84px;
        }
        .latency-bar-fill {
            height: 100%;
            border-radius: 999px;
        }
    </style>

<div class="container container-fluid mt-3 mb-5">

    <?php if ($rawContent === ''): ?>
        <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>
                <strong>Log file not found or empty:</strong> Expected <code class="mono"><?= h($logFile) ?></code>.
            </div>
        </div>
    <?php endif; ?>

    <!-- PHP Parser / Runtime Errors Banner -->
    <?php if (!empty($phpErrors)): ?>
        <div class="card border-danger-subtle mb-4">
            <div class="card-header bg-danger-subtle text-danger-emphasis d-flex align-items-center justify-content-between py-2">
                <div class="d-flex align-items-center gap-2 fw-semibold">
                    <i class="bi bi-bug-fill"></i>
                    <span>PHP Errors Detected in Cron Output (<?= count($phpErrors) ?>)</span>
                </div>
                <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="collapse" data-bs-target="#phpErrorsCollapse" aria-expanded="true">
                    Toggle Details
                </button>
            </div>
            <div class="collapse show" id="phpErrorsCollapse">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">Log Line</th>
                                    <th>Severity</th>
                                    <th>Error Message</th>
                                    <th>Source File</th>
                                    <th class="pe-3">Line</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($phpErrors as $err): ?>
                                    <tr>
                                        <td class="ps-3 mono text-muted">#<?= (int) $err['log_line'] ?></td>
                                        <td><span class="badge text-bg-danger"><?= h($err['type']) ?></span></td>
                                        <td class="fw-medium text-danger-emphasis"><?= h($err['message']) ?></td>
                                        <td class="mono text-secondary"><?= h($err['file'] ?? 'N/A') ?></td>
                                        <td class="pe-3 mono"><?= $err['line'] !== null ? (int) $err['line'] : '-' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- KPI Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl">
            <div class="card kpi-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-primary-subtle text-primary">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Cron Executions</div>
                        <div class="fs-4 fw-bold text-dark"><?= number_format($totalRuns) ?></div>
                        <div class="text-muted small"><?= $emptyRunCount ?> idle (0 due)</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="card kpi-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-success-subtle text-success">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Online Checks</div>
                        <div class="fs-4 fw-bold text-success"><?= number_format($statusCounts['ONLINE']) ?></div>
                        <div class="text-muted small">of <?= number_format($totalChecks) ?> total checks</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="card kpi-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-warning-subtle text-warning-emphasis">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Slow Responses</div>
                        <div class="fs-4 fw-bold text-warning-emphasis"><?= number_format($statusCounts['SLOW']) ?></div>
                        <div class="text-muted small">Exceeded latency threshold</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="card kpi-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-danger-subtle text-danger">
                        <i class="bi bi-exclamation-octagon"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Failed Checks</div>
                        <div class="fs-4 fw-bold text-danger"><?= number_format($statusCounts['FAILED']) ?></div>
                        <div class="text-muted small">Timeouts &amp; HTTP errors</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl">
            <div class="card kpi-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-info-subtle text-info-emphasis">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-medium">Avg Response Time</div>
                        <div class="fs-4 fw-bold text-dark"><?= number_format($avgResponseMs, 1) ?> <span class="fs-6 fw-normal text-muted">ms</span></div>
                        <div class="text-muted small">Across all API calls</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Per-Service Health Overview -->
    <div class="card mb-4">
        <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h5 class="mb-0 fw-semibold">Monitored API Services Summary</h5>
                <div class="text-muted small">Aggregated reliability and latency breakdown by API service</div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Service Name</th>
                        <th>Service ID</th>
                        <th>Target Endpoint / Notes</th>
                        <th class="text-end">Checks</th>
                        <th class="text-end">Online</th>
                        <th class="text-end">Slow</th>
                        <th class="text-end">Failed</th>
                        <th class="text-end">Avg Latency</th>
                        <th class="pe-4">Reliability</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($serviceStats as $sid => $st): ?>
                        <?php
                        $avgSvcMs = $st['total'] > 0 ? ($st['sum_ms'] / $st['total']) : 0.0;
                        $healthyRate = $st['total'] > 0 ? (($st['online'] / $st['total']) * 100.0) : 0.0;
                        $barColor = $healthyRate >= 85 ? 'bg-success' : ($healthyRate >= 50 ? 'bg-warning' : 'bg-danger');
                        ?>
                        <tr>
                            <td class="ps-4 fw-semibold">
                                <button type="button" class="btn btn-sm btn-link text-decoration-none p-0 fw-semibold service-quick-filter" data-service="<?= (int) $sid ?>">
                                    <?= h($st['service_name']) ?>
                                </button>
                            </td>
                            <td class="mono text-secondary small">#<?= (int) $sid ?></td>
                            <td class="mono small text-secondary">
                                <?php if (!empty($st['urls'])): ?>
                                    <?= h(implode(', ', $st['urls'])) ?>
                                <?php else: ?>
                                    <span class="text-muted fst-italic">Endpoint not logged in message</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end mono"><?= (int) $st['total'] ?></td>
                            <td class="text-end mono text-success fw-medium"><?= (int) $st['online'] ?></td>
                            <td class="text-end mono text-warning-emphasis fw-medium"><?= (int) $st['slow'] ?></td>
                            <td class="text-end mono text-danger fw-medium"><?= (int) $st['failed'] ?></td>
                            <td class="text-end mono"><?= number_format($avgSvcMs, 1) ?> ms</td>
                            <td class="pe-4" style="min-width: 150px;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar <?= $barColor ?>" role="progressbar" style="width: <?= number_format($healthyRate, 1) ?>%" aria-valuenow="<?= number_format($healthyRate, 1) ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="mono small fw-semibold"><?= number_format($healthyRate, 1) ?>%</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Filter Controls -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="get" action="cron_logs.php" id="filterForm" class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="filterStatus" class="form-label small fw-semibold text-secondary">Status</label>
                    <select id="filterStatus" name="status" class="form-select">
                        <?php foreach (['ALL' => 'All Statuses', 'ONLINE' => 'ONLINE', 'SLOW' => 'SLOW', 'FAILED' => 'FAILED'] as $val => $label): ?>
                            <option value="<?= $val ?>" <?= $filterStatus === $val ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label for="filterService" class="form-label small fw-semibold text-secondary">API Service</label>
                    <select id="filterService" name="service" class="form-select">
                        <option value="ALL">All Services</option>
                        <?php foreach ($serviceStats as $sid => $st): ?>
                            <option value="<?= (int) $sid ?>" <?= $filterService === (string) $sid ? 'selected' : '' ?>>
                                <?= h($st['service_name']) ?> (#<?= (int) $sid ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label for="filterRun" class="form-label small fw-semibold text-secondary">Cron Run</label>
                    <select id="filterRun" name="run" class="form-select">
                        <option value="ALL">All Runs (<?= $totalRuns ?>)</option>
                        <?php foreach ($runs as $r): ?>
                            <option value="<?= (int) $r['run_number'] ?>" <?= $filterRun === (string) $r['run_number'] ? 'selected' : '' ?>>
                                Run #<?= (int) $r['run_number'] ?> (<?= (int) $r['due_tasks'] ?> due)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label for="filterSearch" class="form-label small fw-semibold text-secondary">Search Service / Message / Body</label>
                    <input type="text" id="filterSearch" name="q" class="form-control" value="<?= h($filterSearch) ?>" placeholder="e.g. HTTPBin, Open-Meteo, temperature_2m...">
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                    <button type="button" id="resetFiltersBtn" class="btn btn-outline-secondary" title="Reset filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Main Tabbed Log View -->
    <ul class="nav nav-tabs mb-3" id="logViewTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold" id="flat-tab" data-bs-toggle="tab" data-bs-target="#flat-pane" type="button" role="tab" aria-controls="flat-pane" aria-selected="true">
                <i class="bi bi-table me-1"></i>Check Entries Table (<span id="visibleEntriesCount"><?= $totalChecks ?></span>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="runs-tab" data-bs-toggle="tab" data-bs-target="#runs-pane" type="button" role="tab" aria-controls="runs-pane" aria-selected="false">
                <i class="bi bi-collection me-1"></i>Cron Run Timeline (<?= $totalRuns ?>)
            </button>
        </li>
    </ul>

    <div class="tab-content" id="logViewTabsContent">

        <!-- Tab 1: Structured Check Entries Table -->
        <div class="tab-pane fade show active" id="flat-pane" role="tabpanel" aria-labelledby="flat-tab">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="entriesTable">
                        <thead>
                            <tr>
                                <th class="ps-3">Run</th>
                                <th>Service</th>
                                <th>Status</th>
                                <th>HTTP</th>
                                <th>Response Time</th>
                                <th>Message</th>
                                <th class="text-end pe-3">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($allEntries as $idx => $e): ?>
                                <?php
                                $modalId = 'entryModal_' . $idx;
                                $rt = $e['response_time_ms'];
                                $svcName = $e['resolved_service_name'];
                                $barPct = min(100.0, max(2.0, ($rt / 8000.0) * 100.0));
                                $rtBarClass = $e['status'] === 'FAILED' ? 'bg-danger' : ($e['status'] === 'SLOW' ? 'bg-warning' : 'bg-success');

                                $matchesFilter = true;
                                if ($filterStatus !== 'ALL' && $e['status'] !== $filterStatus) {
                                    $matchesFilter = false;
                                }
                                if ($filterService !== 'ALL' && (string) $e['api_service_id'] !== $filterService) {
                                    $matchesFilter = false;
                                }
                                if ($filterRun !== 'ALL' && (string) $e['run_number'] !== $filterRun) {
                                    $matchesFilter = false;
                                }
                                if ($filterSearch !== '') {
                                    $haystack = strtolower(
                                        $svcName . ' api #' . $e['api_service_id'] . ' ' .
                                        $e['status'] . ' ' .
                                        $e['http_code'] . ' ' .
                                        $e['message'] . ' ' .
                                        $e['response_body'] . ' ' .
                                        $e['value_checks_raw']
                                    );
                                    if (strpos($haystack, strtolower($filterSearch)) === false) {
                                        $matchesFilter = false;
                                    }
                                }
                                ?>
                                <tr
                                    class="log-entry-row <?= $matchesFilter ? '' : 'd-none' ?>"
                                    data-status="<?= h($e['status']) ?>"
                                    data-service="<?= (int) $e['api_service_id'] ?>"
                                    data-run="<?= (int) $e['run_number'] ?>"
                                    data-search="<?= h(strtolower($svcName . ' api #' . $e['api_service_id'] . ' ' . $e['status'] . ' ' . $e['http_code'] . ' ' . $e['message'] . ' ' . $e['response_body'] . ' ' . $e['value_checks_raw'])) ?>"
                                >
                                    <td class="ps-3 mono fw-semibold text-secondary">#<?= (int) $e['run_number'] ?></td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= h($svcName) ?></div>
                                        <div class="mono small text-muted">ID #<?= (int) $e['api_service_id'] ?></div>
                                    </td>
                                    <td><?= statusBadgeHtml($e['status']) ?></td>
                                    <td><?= httpBadgeHtml($e['http_code']) ?></td>
                                    <td>
                                        <div class="mono small fw-medium"><?= number_format($rt, 2) ?> ms</div>
                                        <div class="latency-bar mt-1">
                                            <div class="latency-bar-fill <?= $rtBarClass ?>" style="width: <?= number_format($barPct, 1) ?>%"></div>
                                        </div>
                                    </td>
                                    <td class="small" style="max-width: 460px;">
                                        <div class="text-break"><?= h($e['message']) ?></div>
                                        <?php if (!empty($e['value_check_items'])): ?>
                                            <div class="mt-1 d-flex flex-wrap gap-1">
                                                <?php foreach ($e['value_check_items'] as $vc): ?>
                                                    <span class="badge bg-light text-dark border mono">
                                                        <?= h($vc['key']) ?>: <strong><?= h($vc['value']) ?></strong>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-3">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#<?= $modalId ?>"
                                        >
                                            <i class="bi bi-eye me-1"></i>Inspect
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div id="noEntriesAlert" class="p-4 text-center text-muted <?= $totalChecks > 0 ? 'd-none' : '' ?>">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    No log check entries match the active filters.
                </div>
            </div>
        </div>

        <!-- Tab 2: Chronological Cron Run Timeline -->
        <div class="tab-pane fade" id="runs-pane" role="tabpanel" aria-labelledby="runs-tab">
            <div class="accordion run-accordion" id="cronRunsAccordion">
                <?php foreach ($runs as $run): ?>
                    <?php
                    $rNum = (int) $run['run_number'];
                    $collapseId = 'runCollapse_' . $rNum;
                    $headingId = 'runHeading_' . $rNum;

                    $rOnline = 0;
                    $rSlow = 0;
                    $rFailed = 0;
                    foreach ($run['entries'] as $re) {
                        if ($re['status'] === 'ONLINE') $rOnline++;
                        elseif ($re['status'] === 'SLOW') $rSlow++;
                        elseif ($re['status'] === 'FAILED') $rFailed++;
                    }
                    ?>
                    <div class="accordion-item border mb-2 rounded overflow-hidden">
                        <h2 class="accordion-header" id="<?= $headingId ?>">
                            <button class="accordion-button collapsed py-3" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>" aria-expanded="false" aria-controls="<?= $collapseId ?>">
                                <div class="d-flex flex-wrap align-items-center justify-content-between w-100 pe-3 gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-bold mono">Run #<?= $rNum ?></span>
                                        <span class="text-muted small mono">(Line #<?= (int) $run['log_line'] ?>)</span>
                                        <span class="badge bg-light text-dark border">
                                            DUE TASKS: <?= (int) $run['due_tasks'] ?>
                                        </span>
                                        <?php if ($run['is_partial']): ?>
                                            <span class="badge text-bg-warning text-dark">Incomplete / Truncated</span>
                                        <?php endif; ?>
                                        <?php if (!empty($run['errors'])): ?>
                                            <span class="badge text-bg-danger"><?= count($run['errors']) ?> PHP Error</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 small">
                                        <?php if ($rOnline > 0): ?><span class="badge rounded-pill text-bg-success"><?= $rOnline ?> Online</span><?php endif; ?>
                                        <?php if ($rSlow > 0): ?><span class="badge rounded-pill text-bg-warning text-dark"><?= $rSlow ?> Slow</span><?php endif; ?>
                                        <?php if ($rFailed > 0): ?><span class="badge rounded-pill text-bg-danger"><?= $rFailed ?> Failed</span><?php endif; ?>
                                        <?php if ($run['is_empty']): ?><span class="text-muted fst-italic">No due tasks</span><?php endif; ?>
                                    </div>
                                </div>
                            </button>
                        </h2>
                        <div id="<?= $collapseId ?>" class="accordion-collapse collapse" aria-labelledby="<?= $headingId ?>" data-bs-parent="#cronRunsAccordion">
                            <div class="accordion-body bg-white">
                                <?php if (!empty($run['errors'])): ?>
                                    <div class="alert alert-danger py-2 px-3 mb-3 small mono">
                                        <?php foreach ($run['errors'] as $rErr): ?>
                                            <div><?= h($rErr['raw']) ?></div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (empty($run['entries'])): ?>
                                    <div class="text-muted small fst-italic">
                                        <?= $run['is_empty'] ? 'Cron cycle completed with 0 due API tasks.' : 'No complete API check entries captured for this run.' ?>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered align-middle mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Service</th>
                                                    <th>Status</th>
                                                    <th>HTTP</th>
                                                    <th>Latency</th>
                                                    <th>Message</th>
                                                    <th>Value Checks</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($run['entries'] as $re): ?>
                                                    <?php $reName = resolveServiceName((int) $re['api_service_id'], (string) $re['api_service_name'], $knownServiceNames); ?>
                                                    <tr>
                                                        <td>
                                                            <div class="fw-semibold text-dark"><?= h($reName) ?></div>
                                                            <div class="mono small text-muted">ID #<?= (int) $re['api_service_id'] ?></div>
                                                        </td>
                                                        <td><?= statusBadgeHtml($re['status']) ?></td>
                                                        <td><?= httpBadgeHtml($re['http_code']) ?></td>
                                                        <td class="mono small"><?= number_format($re['response_time_ms'], 2) ?> ms</td>
                                                        <td class="small"><?= h($re['message']) ?></td>
                                                        <td class="small mono">
                                                            <?php if (!empty($re['value_check_items'])): ?>
                                                                <?php foreach ($re['value_check_items'] as $vc): ?>
                                                                    <div><span class="text-secondary"><?= h($vc['key']) ?>:</span> <strong><?= h($vc['value']) ?></strong></div>
                                                                <?php endforeach; ?>
                                                            <?php else: ?>
                                                                <span class="text-muted"><?= h($re['value_checks_raw'] !== '' ? $re['value_checks_raw'] : 'None') ?></span>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</div>

<!-- Detail Modals for Each Check Entry -->
<?php foreach ($allEntries as $idx => $e): ?>
    <?php
    $modalId = 'entryModal_' . $idx;
    $svcName = $e['resolved_service_name'];
    $prettyBody = $e['is_json'] && $e['decoded_json'] !== null
        ? (string) json_encode($e['decoded_json'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        : $e['response_body'];
    ?>
    <div class="modal fade" id="<?= $modalId ?>" tabindex="-1" aria-labelledby="<?= $modalId ?>Label" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-semibold" id="<?= $modalId ?>Label">
                        Run #<?= (int) $e['run_number'] ?> &middot; <?= h($svcName) ?> <span class="text-muted mono fs-6">(#<?= (int) $e['api_service_id'] ?>)</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="text-muted small">Service</div>
                            <div class="mt-1 fw-semibold"><?= h($svcName) ?> <span class="mono text-muted small">(#<?= (int) $e['api_service_id'] ?>)</span></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-muted small">Status</div>
                            <div class="mt-1"><?= statusBadgeHtml($e['status']) ?></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-muted small">HTTP Code</div>
                            <div class="mt-1"><?= httpBadgeHtml($e['http_code']) ?></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="text-muted small">Response Time</div>
                            <div class="mt-1 mono fw-semibold"><?= number_format($e['response_time_ms'], 2) ?> ms</div>
                        </div>
                    </div>

                    <?php if ($e['threshold_ms'] !== null): ?>
                        <div class="mb-3">
                            <span class="text-muted small">Threshold:</span>
                            <span class="mono fw-semibold"><?= number_format($e['threshold_ms'], 0) ?> ms</span>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <div class="form-label small fw-semibold text-secondary">Check Message</div>
                        <div class="payload-box mono"><?= h($e['message']) ?></div>
                    </div>

                    <?php if (!empty($e['value_check_items'])): ?>
                        <div class="mb-3">
                            <div class="form-label small fw-semibold text-secondary">Extracted Value Checks</div>
                            <div class="table-responsive border rounded">
                                <table class="table table-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th>Field Path</th>
                                            <th>Evaluated Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($e['value_check_items'] as $vc): ?>
                                            <tr>
                                                <td class="mono"><?= h($vc['key']) ?></td>
                                                <td class="mono fw-semibold"><?= h($vc['value']) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php elseif ($e['value_checks_raw'] !== ''): ?>
                        <div class="mb-3">
                            <div class="form-label small fw-semibold text-secondary">Value Checks</div>
                            <div class="payload-box mono"><?= h($e['value_checks_raw']) ?></div>
                        </div>
                    <?php endif; ?>

                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="form-label small fw-semibold text-secondary mb-0">
                                Response Body <?= $e['is_json'] ? '<span class="badge bg-info-subtle text-info-emphasis border ms-1">JSON</span>' : '' ?>
                            </span>
                        </div>
                        <?php if ($prettyBody !== ''): ?>
                            <pre class="payload-box mono mb-0"><?= h($prettyBody) ?></pre>
                        <?php else: ?>
                            <div class="text-muted small fst-italic border rounded p-3 bg-light">Empty response body.</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const statusSelect = document.getElementById('filterStatus');
    const serviceSelect = document.getElementById('filterService');
    const runSelect = document.getElementById('filterRun');
    const searchInput = document.getElementById('filterSearch');
    const resetBtn = document.getElementById('resetFiltersBtn');
    const filterForm = document.getElementById('filterForm');
    const rows = Array.from(document.querySelectorAll('.log-entry-row'));
    const countEl = document.getElementById('visibleEntriesCount');
    const noEntriesAlert = document.getElementById('noEntriesAlert');

    function applyLiveFilters() {
        const stVal = statusSelect.value;
        const svcVal = serviceSelect.value;
        const runVal = runSelect.value;
        const qVal = searchInput.value.trim().toLowerCase();

        let visible = 0;
        rows.forEach(row => {
            const rSt = row.getAttribute('data-status');
            const rSvc = row.getAttribute('data-service');
            const rRun = row.getAttribute('data-run');
            const rSearch = row.getAttribute('data-search') || '';

            let show = true;
            if (stVal !== 'ALL' && rSt !== stVal) show = false;
            if (svcVal !== 'ALL' && rSvc !== svcVal) show = false;
            if (runVal !== 'ALL' && rRun !== runVal) show = false;
            if (qVal !== '' && !rSearch.includes(qVal)) show = false;

            row.classList.toggle('d-none', !show);
            if (show) visible++;
        });

        if (countEl) countEl.textContent = String(visible);
        if (noEntriesAlert) noEntriesAlert.classList.toggle('d-none', visible > 0);
    }

    filterForm.addEventListener('submit', function (e) {
        e.preventDefault();
        applyLiveFilters();
    });
    statusSelect.addEventListener('change', applyLiveFilters);
    serviceSelect.addEventListener('change', applyLiveFilters);
    runSelect.addEventListener('change', applyLiveFilters);
    searchInput.addEventListener('input', applyLiveFilters);

    resetBtn.addEventListener('click', function () {
        statusSelect.value = 'ALL';
        serviceSelect.value = 'ALL';
        runSelect.value = 'ALL';
        searchInput.value = '';
        applyLiveFilters();
    });

    document.querySelectorAll('.service-quick-filter').forEach(btn => {
        btn.addEventListener('click', function () {
            const svc = this.getAttribute('data-service');
            if (svc) {
                serviceSelect.value = svc;
                applyLiveFilters();
                document.getElementById('flat-tab').click();
                document.getElementById('entriesTable').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    applyLiveFilters();
});
</script>
<?php require_once(__DIR__.'/../includes/footer.php'); ?>