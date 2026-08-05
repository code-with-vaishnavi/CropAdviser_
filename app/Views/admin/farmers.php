<?= view('admin/header'); ?>
<?= view('admin/sidebar'); ?>

<div class="container mt-4">

<h2>Farmers List</h2>

<table class="table table-bordered table-striped">

<thead>
    
<tr>
    <th>Sr.No</th>
    <th>Name</th>
    <th>Email</th>
    <th>Mobile</th>
    <th>Village</th>
    <th>District</th>
    <th>State</th>
    <th>Action</th>
</tr>
</thead>

<tbody>


    <?php $i = 1; ?>

<?php foreach($farmers as $farmer): ?>

<tr>
    <td><?= $i++; ?></td>
    <td><?= $farmer['full_name']; ?></td>
    <td><?= $farmer['email']; ?></td>
    <td><?= $farmer['mobile']; ?></td>
    <td><?= $farmer['village']; ?></td>
    <td><?= $farmer['district']; ?></td>
    <td><?= $farmer['state']; ?></td>
    <td>
        <a href="/admin/edit-farmer/<?= $farmer['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="/admin/delete-farmer/<?= $farmer['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>



<?php endforeach; ?>

</tbody>

</table>

<?php if(session()->getFlashdata('success')): ?>

<div class="alert alert-success">
    <?= session()->getFlashdata('success'); ?>
</div>

<?php endif; ?>

</div>

<?= view('admin/footer'); ?>