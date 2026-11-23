<style>
    .navbar-modern {
        background-color: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        padding: 0.75rem 1.5rem;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .navbar-modern .navbar-brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        font-size: 1.1rem;
        color: #1a1d20;
        letter-spacing: -0.2px;
    }
    .brand-badge {
        width: 34px;
        height: 34px;
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .navbar-modern .nav-link {
        color: #495057;
        font-weight: 500;
        font-size: 0.925rem;
        padding: 0.5rem 0.9rem !important;
        border-radius: 8px;
        margin: 0 2px;
        transition: all 0.18s ease;
    }
    .navbar-modern .nav-link:hover {
        color: #0d6efd;
        background-color: rgba(13, 110, 253, 0.05);
    }
    .navbar-modern .nav-link.active {
        color: #0d6efd;
        background-color: rgba(13, 110, 253, 0.1);
        font-weight: 600;
    }
    .navbar-modern .dropdown-menu {
        border: 1px solid rgba(0, 0, 0, 0.06);
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        padding: 0.5rem;
        margin-top: 0.5rem;
    }
    .navbar-modern .dropdown-item {
        border-radius: 8px;
        padding: 0.5rem 0.85rem;
        font-size: 0.9rem;
        color: #343a40;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .navbar-modern .dropdown-item:hover {
        background-color: #f4f6f9;
        color: #0d6efd;
    }
    .btn-logout {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #dc3545;
        background-color: rgba(220, 53, 69, 0.08);
        border: 1px solid transparent;
        border-radius: 8px;
        padding: 0.45rem 0.95rem;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .btn-logout:hover {
        background-color: #dc3545;
        color: #ffffff;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-light navbar-modern sticky-top">
    <div class="container-fluid">
        <!-- Brand Logo & Title -->
        <a class="navbar-brand" href="/">
            <span class="brand-badge">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                </svg>
            </span>
            API Monitor
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPath === '/' ? 'active' : '' ?>" aria-current="page" href="/">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPath === '/monitoring-history' ? 'active' : '' ?>" href="/monitoring-history">History</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPath === '/api-service/manage' ? 'active' : '' ?>" href="/api-service/manage">API Services</a>
                </li>

                 <li class="nav-item">
                    <a class="nav-link <?= $currentPath === '/hosts/manage' ? 'active' : '' ?>" href="/hosts/manage">Hosts Configuration</a>
                </li>

                 <li class="nav-item">
                    <a class="nav-link <?= $currentPath === '/logs' ? 'active' : '' ?>" href="/logs">Logs</a>
                </li>

                 <li class="nav-item">
                    <a class="nav-link <?= $currentPath === '/notification' ? 'active' : '' ?>" href="/notification">Notification</a>
                </li>

                 <li class="nav-item">
                    <a class="nav-link <?= $currentPath === '/settings' ? 'active' : '' ?>" href="/settings">Settings</a>
                </li>


            </ul>

            <!-- Right-aligned Logout Action -->
            <div class="d-flex align-items-center mt-2 mt-lg-0">
                <a href="/logout" class="btn-logout">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>