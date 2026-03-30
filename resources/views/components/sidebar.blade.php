<ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordion">
    <div class="sidebar-brand d-flex align-items-center justify-content-center">
        <div class="sidebar-brand-icon">
            <i class="fas fa-clipboard-list"></i>
        </div>
        <div class="sidebar-brand-text mx-3" style="font-size: 13px;">
            BelajarDulu
        </div>
    </div>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ $Dashboard ?? '' }}">
        <a href="{{ route('dashboard') }}" class="nav-link">
            <i class="bi bi-chat-dots me-1"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        MENU ADMIN CEKAKAKAKAK
    </div>

    <li class="nav-item {{ $menuPengaduanA ?? '' }}">
        <a href="{{ route('pengaduanA') }}" class="nav-link">
            <i class="bi bi-chat-dots me-1"></i>
            <span>Pengaduan</span>
        </a>
    </li>

    <li class="nav-item {{ $historyA ?? '' }}">
        <a href="{{ route('HistoryA') }}" class="nav-link">
            <i class="bi bi-block-history me-1"></i>
            <span>History</span>
        </a>
    </li>

    <li class="nav-item {{ $Kategori ?? '' }}">
        <a href="{{ route('Kategori') }}" class="nav-link">
            <i class="bi bi-tag me-1"></i>
            <span>Kategori</span>
        </a>
    </li>

    <div class="sidebar-heading">
        MENU SISWA GOKILLLLLLL
    </div>

    <li class="nav-item {{ $menuPengaduanS ?? '' }}">
        <a href="{{ route('pengaduanS') }}" class="nav-link">
            <i class="bi bi-chat-dots me-1"></i>
            <span>Pengaduan</span>
        </a>
    </li>

    <li class="nav-item {{ $menuHistoryS ?? '' }}">
        <a href="{{ route('historyS') }}" class="nav-link">
            <i class="bi bi-block-history me-1"></i>
            <span>History</span>
        </a>
    </li>

    <hr class="sidebar-divider">
</ul>