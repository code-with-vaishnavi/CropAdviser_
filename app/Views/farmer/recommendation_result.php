<!DOCTYPE html>
<html>
<head>

<title>Recommendation Result</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="text-success">Recommended Crop</h2>

<?php if($result): ?>

<div class="card shadow p-4">

<h4>🌾 Crop:
<?= esc($result['recommended_crop']) ?>
</h4>

<p><strong>Soil Type:</strong>
<?= esc($result['soil_type']) ?>
</p>

<p><strong>Season:</strong>
<?= esc($result['season']) ?>
</p>

<p><strong>Fertilizer:</strong>
<?= esc($result['fertilizer']) ?>
</p>

<p><strong>Irrigation:</strong>
<?= esc($result['irrigation']) ?>
</p>

</div>

<?php else: ?>

<div class="alert alert-danger">
No recommendation found for the selected soil type and season.
</div>

<?php endif; ?>

<a href="<?= base_url('recommendation') ?>" class="btn btn-primary mt-3">
Try Again
</a>

</div>

</body>
</html>