<?php
require_once(__DIR__.'/../Controllers/HostController.php');
$host_controller = new HostController();

/**
 * Checks whether a URL is allowed by any host rule in $data_array.
 *
 * @param string $url             The full URL to validate
 * @param array  $data_array      Array of host rule rows from your config/database
 * @param bool   $allowSubdomains Whether subdomains of host_name should match
 * @return array|null             Returns the matching rule array on success, or null if disallowed
 */

$data_array = $host_controller->find_all();

function matchUrlAgainstHostRules(
    string $url,
    array $data_array,
    bool $allowSubdomains = true
): ?array {
    $url = trim($url);
    if ($url === '' || empty($data_array)) {
        return null;
    }

    // Reject '@' in authority to prevent userinfo@host spoofing
    if (str_contains($url, '@')) {
        return null;
    }

    $parts = parse_url($url);
    if ($parts === false || empty($parts['scheme']) || empty($parts['host'])) {
        return null;
    }

    $scheme = strtolower($parts['scheme']);
    if (!in_array($scheme, ['http', 'https'], true)) {
        return null;
    }

    $actualHost = strtolower(trim($parts['host'], "[] \t\n\r\0\x0B."));
    if ($actualHost === '') {
        return null;
    }

    // Determine effective port from URL or default scheme port
    $effectivePort = isset($parts['port'])
        ? (int) $parts['port']
        : ($scheme === 'https' ? 443 : 80);

    foreach ($data_array as $rule) {
        if (!is_array($rule)) {
            continue;
        }

        // 1. Check active status
        $status = $rule['status'] ?? 0;
        if ((int) $status !== 1 && $status !== true) {
            continue;
        }

        // 2. Check allowed_http (HTTP | HTTPS | BOTH)
        $allowedHttp = strtoupper(trim((string) ($rule['allowed_http'] ?? 'BOTH'), " \t\n\r\0\x0B\"'"));
        $schemeAllowed = match ($allowedHttp) {
            'HTTP'  => $scheme === 'http',
            'HTTPS' => $scheme === 'https',
            'BOTH', '' => in_array($scheme, ['http', 'https'], true),
            default => false,
        };
        if (!$schemeAllowed) {
            continue;
        }

        // 3. Check ports if specified
        $rawPorts = trim((string) ($rule['ports'] ?? ''), " \t\n\r\0\x0B\"'");
        if ($rawPorts !== '') {
            $allowedPorts = array_filter(
                array_map(
                    static fn(string $p): int => (int) trim($p),
                    explode(',', $rawPorts)
                ),
                static fn(int $p): bool => $p > 0 && $p <= 65535
            );

            if (!empty($allowedPorts) && !in_array($effectivePort, $allowedPorts, true)) {
                continue;
            }
        }

        // 4. Check host_name or loopback allowance
        $targetHost = strtolower(trim((string) ($rule['host_name'] ?? ''), "[] \t\n\r\0\x0B."));
        $allowLoopback = !empty($rule['allow_loop_back']) && (int) $rule['allow_loop_back'] === 1;

        $hostMatches = false;

        if ($targetHost !== '') {
            if ($actualHost === $targetHost) {
                $hostMatches = true;
            } elseif ($allowSubdomains && str_ends_with($actualHost, '.' . $targetHost)) {
                $hostMatches = true;
            }
        }

        if (!$hostMatches && $allowLoopback && isLoopbackHost($actualHost)) {
            $hostMatches = true;
        }

        if ($hostMatches) {
            return $rule;
        }
    }

    return null;
}

/**
 * Helper to identify loopback hosts (localhost, 127.0.0.0/8, ::1, *.localhost).
 */
function isLoopbackHost(string $host): bool
{
    if ($host === 'localhost' || str_ends_with($host, '.localhost') || $host === '::1') {
        return true;
    }

    if (filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false) {
        $ipLong = ip2long($host);
        $startLong = ip2long('127.0.0.0');
        $endLong = ip2long('127.255.255.255');
        return $ipLong !== false && $ipLong >= $startLong && $ipLong <= $endLong;
    }

    return false;
}

/**
 * Convenience boolean wrapper if you only need true/false.
 */
function urlAllowedByHostRules(string $url, array $data_array, bool $allowSubdomains = true): bool
{
    return matchUrlAgainstHostRules($url, $data_array, $allowSubdomains) !== null;
}




// Using your $data_array:
// urlAllowedByHostRules('https://mail.gmail.com/inbox', $data_array);        // true (HTTPS + subdomain of gmail.com)
// urlAllowedByHostRules('http://gmail.com/inbox', $data_array);             // false (gmail.com requires HTTPS)
// urlAllowedByHostRules('https://localhost:8443/test', $data_array);        // true (gmail.com rule has allow_loop_back = 1)

// urlAllowedByHostRules('http://github.com/trending', $data_array);         // true (github.com allows BOTH HTTP & HTTPS)
// urlAllowedByHostRules('http://127.0.0.1/test', $data_array);            // false (github.com & twitter.org have allow_loop_back = 0)

// urlAllowedByHostRules('http://twitter.org:8080/feed', $data_array);       // true (port 8080 is in "8080, 9090")
// urlAllowedByHostRules('http://twitter.org:3000/feed', $data_array);       // false (port 3000 is not in "8080, 9090")

// Inspect which rule matched:
// $matchedRule = matchUrlAgainstHostRules('https://twitter.org:9090/api', $data_array);
// Returns the twitter.org rule array, or null if rejected.