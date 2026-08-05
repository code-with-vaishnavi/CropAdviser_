<?= view('admin/header'); ?>
<?= view('admin/sidebar'); ?>

<div class="container mt-4">

<h3>Add New Crop</h3>

<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success">
    <?= session()->getFlashdata('success'); ?>
</div>
<?php endif; ?>

<form action="<?= base_url('admin/save-crop') ?>" method="post">

<div class="mb-3">
<label>Crop Name</label>
<input type="text" name="crop_name" class="form-control" required>
</div>

<div class="mb-3">
<label>Season</label>
<select name="season" class="form-control">
<option>Kharif/Monsoon</option>
<option>Rabi/Winter</option>
<option>Zaid/Spring</option>
</select>
</div>

<div class="mb-3">
<label>Soil Type</label>
<input type="text" name="soil_type" class="form-control">
</div>

<div class="mb-3">
<label>Fertilizer</label>
<input type="text" name="fertilizer" class="form-control">
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control"></textarea>
</div>

<button class="btn btn-success">Save Crop</button>

</form>

</div>

<?= view('admin/footer'); ?>