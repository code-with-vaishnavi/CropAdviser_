<?= $this->include('layouts/header'); ?>
<?= $this->include('layouts/navbar'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>CropAdvisor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>


<!--<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="#">🌱 CropAdvisor</a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="/">Home</a>
            <a class="nav-link" href="/about">About</a>
            <a class="nav-link" href="#">Services</a>
            <a class="nav-link" href="/contact">Contact</a>
        </div>
    </div>
</nav> -->

<section class="hero">
    <div class="container">
        <h1>Smart Crop Recommendation</h1>
        <p>Helping farmers choose the right crop with weather-based advice.</p>

        <a href="/register" class="btn btn-light">Register Now</a>
    </div>
</section>

<div class="container mt-5">

    <div class="row">

        <div class="col-md-4">
            <div class="card feature-card shadow">
                <div class="card-body text-center">
                    <h3>🌱</h3>
                    <h4>Crop Recommendation</h4>
                    <p>Get the best crop according to soil and season.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card shadow">
                <div class="card-body text-center">
                    <h3>🌦</h3>
                    <h4>Weather Advisory</h4>
                    <p>Live weather information for better farming decisions.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card feature-card shadow">
                <div class="card-body text-center">
                    <h3>👨‍🌾</h3>
                    <h4>Farmer Friendly</h4>
                    <p>Easy-to-use portal for all farmers.</p>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>

<?= $this->include('layouts/footer'); ?>
