<?= view('admin/header'); ?>
<?= view('admin/sidebar'); ?>

<div class="container mt-4">

<div class="d-flex justify-content-between mb-3">
<h3>Crop List</h3>

<a href="<?= base_url('admin/add-crop') ?>" class="btn btn-success">
Add Crop
</a>

</div>

<?php if(session()->getFlashdata('success')): ?>
<div class="alert alert-success">
<?= session()->getFlashdata('success'); ?>
</div>
<?php endif; ?>

<table class="table table-bordered table-hover">

<thead class="table-success">

<tr>

<th>#</th>
<th>Crop</th>
<th>Season</th>
<th>Soil</th>
<th>Fertilizer</th>
<th>Description</th>

</tr>

</thead>

<tbody>

<?php $i=1; foreach($crops as $crop): ?>

<tr>

<td><?= $i++; ?></td>

<td><?= $crop['crop_name']; ?></td>

<td><?= $crop['season']; ?></td>

<td><?= $crop['soil_type']; ?></td>

<td><?= $crop['fertilizer']; ?></td>

<td><?= $crop['description']; ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<?= view('admin/footer'); ?>