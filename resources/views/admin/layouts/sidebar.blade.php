<!-- Sidebar -->
<div class="sidebar shadow-lg" id="sidebar">
    <div class="sidebar-header d-flex align-items-center justify-content-between px-3 py-3 border-bottom">
        <div class="sidebar-brand d-flex align-items-center gap-2">
            <i class="fas fa-layer-group fa-lg"></i>
            <span class="sidebar-brand-text fw-bold fs-5">Admin KIK</span>
        </div>
        <button id="sidebarToggle" class="btn btn-link p-0 ms-2" title="Toggle Sidebar">
            <i class="fas fa-bars fa-lg"></i>
        </button>
    </div>
    <nav class="sidebar-nav mt-3">
        <ul class="nav flex-column">
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <span class="sidebar-icon"><i class="fas fa-fw fa-tachometer-alt"></i></span>
                    <span class="sidebar-label">Dashboard Overview</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center {{ Request::is('admin/ebt*') ? 'active' : '' }}" href="{{ route('admin.ebt.index') }}">
                    <span class="sidebar-icon"><i class="fas fa-fw fa-lightbulb"></i></span>
                    <span class="sidebar-label">EBT</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center {{ Request::is('admin/pt*') ? 'active' : '' }}" href="{{ route('admin.pt.index') }}">
                    <span class="sidebar-icon"><i class="fas fa-fw fa-industry"></i></span>
                    <span class="sidebar-label">PT</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center {{ Request::is('admin/pig*') ? 'active' : '' }}" href="{{ route('admin.pig.index') }}">
                    <span class="sidebar-icon"><i class="fas fa-fw fa-gamepad"></i></span>
                    <span class="sidebar-label">PIG</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center {{ Request::is('admin/ia*') ? 'active' : '' }}" href="{{ route('admin.ia.index') }}">
                    <span class="sidebar-icon"><i class="fas fa-fw fa-tag"></i></span>
                    <span class="sidebar-label">IA</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center {{ Request::is('admin/indikasi-geografis*') ? 'active' : '' }}" href="{{ route('admin.indikasi-geografis.index') }}">
                    <span class="sidebar-icon"><i class="fas fa-fw fa-globe"></i></span>
                    <span class="sidebar-label">IG</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center {{ Request::is('admin/sdg*') ? 'active' : '' }}" href="{{ route('admin.sdg.index') }}">
                    <span class="sidebar-icon"><i class="fas fa-fw fa-seedling"></i></span>
                    <span class="sidebar-label">SDG</span>
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center {{ Request::is('admin/berita*') ? 'active' : '' }}" href="{{ route('admin.berita.index') }}">
                    <span class="sidebar-icon"><i class="fas fa-fw fa-newspaper"></i></span>
                    <span class="sidebar-label">Berita</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

<style>
.sidebar {
    min-height: 100vh;
    width: 280px;
    background: #1B365D;
    color: #fff;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: fixed;
    left: 0;
    top: 0;
    z-index: 1040;
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
    border: 1px solid #FFD700;
    display: flex;
    flex-direction: column;
    backdrop-filter: blur(10px);
}

.sidebar.toggled {
    width: 80px;
}

.sidebar-header {
    background: rgba(255,255,255,0.05);
    border-bottom: 1px solid rgba(255,255,255,0.1) !important;
}

.sidebar-brand {
    color: #fff;
    font-size: 1.25rem;
    font-weight: 700;
    letter-spacing: 0.8px;
    white-space: nowrap;
    overflow: hidden;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.sidebar.toggled .sidebar-brand-text {
    display: none;
}

.sidebar-nav {
    flex: 1 1 auto;
    padding-top: 1rem;
    overflow-y: auto;
    max-height: calc(100vh - 70px);
}

.nav-link {
    color: rgba(255,255,255,0.9);
    border-radius: 0 25px 25px 0;
    padding: 0.75rem 1.5rem;
    font-size: 1rem;
    font-weight: 500;
    transition: all 0.3s ease;
    gap: 0.75rem;
    margin: 0.25rem 0;
    position: relative;
    overflow: hidden;
}

.nav-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 0;
    height: 100%;
    background: rgba(255,255,255,0.1);
    transition: width 0.3s ease;
    z-index: -1;
}

.nav-link:hover::before,
.nav-link.active::before {
    width: 100%;
}

.nav-link .sidebar-icon {
    width: 1.8rem;
    text-align: center;
    font-size: 1.2rem;
    flex-shrink: 0;
    transition: transform 0.3s ease;
}

.nav-link .sidebar-label {
    transition: all 0.3s ease;
    font-weight: 500;
}

.nav-link:hover, .nav-link.active {
    color: #fff;
    background: rgba(255,255,255,0.15);
    font-weight: 600;
    transform: translateX(5px);
}

.nav-link:hover .sidebar-icon,
.nav-link.active .sidebar-icon {
    transform: scale(1.1);
}

.sidebar.toggled .sidebar-label {
    opacity: 0;
    width: 0;
    overflow: hidden;
    display: inline-block;
}

.sidebar.toggled .sidebar-header {
    justify-content: center !important;
}

.sidebar.toggled .nav-link {
    justify-content: center;
    padding-left: 0.75rem;
    padding-right: 0.75rem;
    border-radius: 50%;
    margin: 0.5rem auto;
    width: 50px;
    height: 50px;
}

.sidebar.toggled .sidebar-icon {
    margin-right: 0;
}

#sidebarToggle {
    color: #fff;
    background: none;
    border: none;
    outline: none;
    box-shadow: none;
    transition: all 0.3s ease;
    padding: 0.5rem;
    border-radius: 50%;
}

#sidebarToggle:hover {
    color: #fff;
    background: rgba(255,255,255,0.1);
    transform: rotate(90deg);
}

@media (max-width: 768px) {
    .sidebar {
        left: -280px;
        width: 280px;
        transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1), width 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .sidebar.toggled {
        left: 0;
        width: 80px;
    }
}
</style>

@push('scripts')
<script>
document.getElementById('sidebarToggle').addEventListener('click', function() {
    document.getElementById('sidebar').classList.toggle('toggled');
    // Save state to localStorage
    const isToggled = document.getElementById('sidebar').classList.contains('toggled');
    localStorage.setItem('sidebarToggled', isToggled);
});

// Restore state on page load
document.addEventListener('DOMContentLoaded', function() {
    const isToggled = localStorage.getItem('sidebarToggled') === 'true';
    if (isToggled) {
        document.getElementById('sidebar').classList.add('toggled');
    }
});
</script>
@endpush