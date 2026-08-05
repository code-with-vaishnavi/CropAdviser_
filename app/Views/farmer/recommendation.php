<!DOCTYPE html>
<html>
<head>
    <title>Crop Recommendation</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="text-success">Crop Recommendation</h2>

<form action="<?= base_url('recommendation/result') ?>" method="post">

<div class="mb-3">
<label>Soil Type</label>

<select name="soil_type" class="form-control" required>
<option value="">Select Soil Type</option>
<option>Black Soil</option>
<option>Red Soil</option>
<option>Alluvial Soil</option>
<option>Sandy Soil</option>
</select>

</div>

<div class="mb-3">

<label>Season</label>

<select name="season" class="form-control" required>

<option value="">Select Season</option>
<option>Kharif</option>
<option>Rabi</option>
<option>Summer</option>

</select>

</div>

<button class="btn btn-success">
Get Recommendation
</button>

</form>

</div>

</body>
</html>