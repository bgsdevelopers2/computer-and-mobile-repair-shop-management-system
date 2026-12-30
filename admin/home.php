<?php
$stats = [
    'services' => (int) $conn->fetchValue('SELECT COUNT(*) FROM service_list WHERE delete_flag = 0', [], 0),
    'clients' => (int) $conn->fetchValue('SELECT COUNT(*) FROM client_list WHERE delete_flag = 0', [], 0),
    'pending' => (int) $conn->fetchValue('SELECT COUNT(*) FROM repair_list WHERE status = 0', [], 0),
    'approved' => (int) $conn->fetchValue('SELECT COUNT(*) FROM repair_list WHERE status = 1', [], 0),
    'in_progress' => (int) $conn->fetchValue('SELECT COUNT(*) FROM repair_list WHERE status = 2', [], 0),
    'checking' => (int) $conn->fetchValue('SELECT COUNT(*) FROM repair_list WHERE status = 3', [], 0),
    'done' => (int) $conn->fetchValue('SELECT COUNT(*) FROM repair_list WHERE status = 4', [], 0),
    'cancelled' => (int) $conn->fetchValue('SELECT COUNT(*) FROM repair_list WHERE status = 5', [], 0),
];
?>
<style>
    #cover-img{
        object-fit:cover;
        object-position:center center;
        width: 100%;
        height: 100%;
    }
</style>
<h1>Welcome to <?= e($_settings->info('name')) ?> - Admin Panel</h1>
<hr class="border-info">
<div class="row">
    <div class="col-12 col-sm-12 col-md-6 col-lg-3">
        <div class="info-box bg-gradient-light shadow">
            <span class="info-box-icon bg-gradient-info elevation-1"><i class="fas fa-th-list"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Services</span>
                <span class="info-box-number text-right"><?= $stats['services'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-12 col-md-6 col-lg-3">
        <div class="info-box bg-gradient-light shadow">
            <span class="info-box-icon bg-gradient-primary elevation-1"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Clients</span>
                <span class="info-box-number text-right"><?= $stats['clients'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-12 col-md-6 col-lg-3">
        <div class="info-box bg-gradient-light shadow">
            <span class="info-box-icon bg-gradient-secondary elevation-1"><i class="fas fa-tools"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pending Repairs</span>
                <span class="info-box-number text-right"><?= $stats['pending'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-12 col-md-6 col-lg-3">
        <div class="info-box bg-gradient-light shadow">
            <span class="info-box-icon bg-gradient-primary elevation-1"><i class="fas fa-tools"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Approved Repairs</span>
                <span class="info-box-number text-right"><?= $stats['approved'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-12 col-md-6 col-lg-3">
        <div class="info-box bg-gradient-light shadow">
            <span class="info-box-icon bg-gradient-info elevation-1"><i class="fas fa-tools"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">In-Progress Repairs</span>
                <span class="info-box-number text-right"><?= $stats['in_progress'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-12 col-md-6 col-lg-3">
        <div class="info-box bg-gradient-light shadow">
            <span class="info-box-icon bg-gradient-warning elevation-1"><i class="fas fa-tools"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Checking Repairs</span>
                <span class="info-box-number text-right"><?= $stats['checking'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-12 col-md-6 col-lg-3">
        <div class="info-box bg-gradient-light shadow">
            <span class="info-box-icon bg-gradient-success elevation-1"><i class="fas fa-tools"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Done Repairs</span>
                <span class="info-box-number text-right"><?= $stats['done'] ?></span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-12 col-md-6 col-lg-3">
        <div class="info-box bg-gradient-light shadow">
            <span class="info-box-icon bg-gradient-danger elevation-1"><i class="fas fa-tools"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Cancelled Repairs</span>
                <span class="info-box-number text-right"><?= $stats['cancelled'] ?></span>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="w-100" style="height:50vh">
    <img src="<?= e(validate_image((string) $_settings->info('cover'))) ?>" alt="System Cover Image" id="cover-img" class="img-fluid h-100 bg-gradient-dark">
</div>
