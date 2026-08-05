<!DOCTYPE html>
<html>
<head>
    <title>CropAdvisor Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="#">🌱 CropAdvisor</a>

        <span class="text-white">
            Welcome,
            <?= session()->get('farmer_name') ?>
        </span>
    </div>
</nav>

<div class="container mt-5">

<div class="row">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h4>🌾 Crop Recommendation</h4>

<p>Find the best crop according to soil and season.</p>

<a href="/crop-recommendation" class="btn btn-success">

Open

</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h4>🌦 Weather</h4>

<p>Check today's weather information.</p>

<a href="#" class="btn btn-primary">

Coming Soon

</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h4>👤 Profile</h4>

<p>Manage your account.</p>

<a href="#" class="btn btn-warning">

Coming Soon

</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>