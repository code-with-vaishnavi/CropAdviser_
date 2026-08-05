<?= view('admin/header'); ?>
<?= view('admin/sidebar'); ?>

<div class="container mt-4">

    <h2>Edit Farmer</h2>

    <form action="/admin/update-farmer/<?= $farmer['id']; ?>" method="post">

        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control"
                   value="<?= $farmer['full_name']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                   value="<?= $farmer['email']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Mobile</label>
            <input type="text" name="mobile" class="form-control"
                   value="<?= $farmer['mobile']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Village</label>
            <input type="text" name="village" class="form-control"
                   value="<?= $farmer['village']; ?>" required>
        </div>

        <div class="mb-3">
            <label>District</label>
            <input type="text" name="district" class="form-control"
                   value="<?= $farmer['district']; ?>" required>
        </div>

        <div class="mb-3">
            <label>State</label>
            <input type="text" name="state" class="form-control"
                   value="<?= $farmer['state']; ?>" required>
        </div>

        <button type="submit" class="btn btn-success">
            Update Farmer
        </button>

        <a href="/admin/farmers" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

<?= view('admin/footer'); ?>