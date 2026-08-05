<?= $this->include('admin/header'); ?>

<?= $this->include('admin/sidebar'); ?>

<h2 class="mb-4">
Dashboard
</h2>

<div class="row">

    <div class="col-md-3 mb-4">
        <div class="card shadow border-0">
            <div class="card-body text-center">
                <h5>Total Farmers</h5>
                <h2><?= $totalFarmers; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card shadow border-0">
            <div class="card-body text-center">
                <h5>Total Crops</h5>
                <h2>0</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card shadow border-0">
            <div class="card-body text-center">
                <h5>Recommendations</h5>
                <h2>0</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card shadow border-0">
            <div class="card-body text-center">
                <h5>Weather Reports</h5>
                <h2>0</h2>
            </div>
        </div>
    </div>

</div>

<div class="card shadow">

    <div class="card-header bg-success text-white">
        Welcome
    </div>

    <div class="card-body">

        <h4>Welcome, <?= session()->get('admin_name'); ?> 👋</h4>

        <p>
            You are successfully logged in to the CropAdvisor Admin Dashboard.
        </p>

    </div>

</div>

<?= $this->include('admin/footer'); ?>