<!DOCTYPE html>
<html>
<head>
    <title>Farmer Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="text-success mb-4">Farmer Registration</h2>

           <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
                <?php endif; ?>

   <form action="/save-farmer" method="post">

        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Mobile</label>
            <input type="text" name="mobile" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Village</label>
            <input type="text" name="village" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>District</label>
            <input type="text" name="district" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>State</label>
            <input type="text" name="state" class="form-control" required>
        </div>

        <button class="btn btn-success">
            Register
        </button>

    </form>

</div>

</body>
</html>