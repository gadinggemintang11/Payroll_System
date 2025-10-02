<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="Dashboard">
        <div class="sidebar-brand-text mx-3">Payroll App</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item">
        <a class="nav-link" href="#">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Master Data
    </div>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo site_url('master_gaji'); ?>">
            <i class="fas fa-fw fa-users"></i>
            <span>Master Gaji</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="<?php echo site_url('master_karyawan'); ?>">
            <i class="fas fa-fw fa-users"></i>
            <span>Data Karyawan</span></a>
    </li>
    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Transaksi
    </div>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo site_url('absensi'); ?>">
            <i class="fas fa-fw fa-upload"></i>
            <span>Upload Absensi</span></a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="<?php echo site_url('hitung_gaji'); ?>">
            <i class="fas fa-fw fa-calculator"></i>
            <span>Hitung Gaji</span></a>
    </li>
    

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                <i class="fa fa-bars"></i>
            </button>
        </nav>
        ```