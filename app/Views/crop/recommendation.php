<!DOCTYPE html>
<html>

<head>

<title>Crop Recommendation</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="text-success">

Crop Recommendation

</h2>

<hr>

<form action="/predict" method="post">

<?php if(isset($crop)): ?>

<div class="alert alert-success mt-4">

<h4>Recommended Crop</h4>

<h2><?= $crop ?></h2>

</div>

<?php endif; ?>

<div class="mb-3">

<label>Soil Type</label>

<select name="soil" class="form-select">

<option>Black Soil</option>

<option>Red Soil</option>

<option>Clay Soil</option>

<option>Sandy Soil</option>

</select>

</div>

<div class="mb-3">

<label>Season</label>

<select name="season" class="form-select">

<option>Kharif</option>

<option>Rabi</option>

<option>Zaid</option>

</select>

</div>

<button class="btn btn-success">

Recommend Crop

</button>

</form>

</div>

</body>

</html>