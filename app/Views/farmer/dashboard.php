<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Farmer Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f7f9;
}

.sidebar{
    width:260px;
    height:100vh;
    background:linear-gradient(180deg,#2E7D32,#1B5E20);
    position:fixed;
    color:white;
}

.sidebar h3{
    padding:20px;
    text-align:center;
    font-weight:bold;
}

.sidebar a{
    display:block;
    color:white;
    padding:15px 25px;
    text-decoration:none;
    transition:.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,.15);
    padding-left:35px;
}

.content{
    margin-left:260px;
    padding:30px;
}

.topbar{
    background:white;
    padding:15px 25px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.card-box{
    border:none;
    border-radius:18px;
    color:white;
    transition:.3s;
}

.card-box:hover{
    transform:translateY(-8px);
}

.bg1{
    background:linear-gradient(45deg,#43A047,#66BB6A);
}

.bg2{
    background:linear-gradient(45deg,#FB8C00,#FBC02D);
}

.bg3{
    background:linear-gradient(45deg,#1976D2,#42A5F5);
}

.bg4{
    background:linear-gradient(45deg,#8E24AA,#BA68C8);
}

.icon{
    font-size:40px;
}

</style>

</head>

<body>

<div class="sidebar">

<h3>🌾 CropAdvisor</h3>

<a href="<?= base_url('dashboard') ?>">
<i class="fa fa-home"></i> Dashboard
</a>

<a href="<?= base_url('recommendation') ?>">
<i class="fa fa-seedling"></i> Crop Recommendation
</a>

<a href="#">
<i class="fa fa-history"></i> History
</a>

<a href="#">
<i class="fa fa-user"></i> My Profile
</a>

<a href="<?= base_url('/') ?>">
<i class="fa fa-arrow-left"></i> Home
</a>

</div>

<div class="content">

<div class="topbar">

<h3>Welcome Farmer 👨‍🌾</h3>

<p class="text-muted">
Smart Crop Recommendation System
</p>

</div>

<div class="row mt-4">

<div class="col-md-3">

<div class="card card-box bg1 p-4">

<div class="icon">
🌱
</div>

<h5 class="mt-3">
Crop Recommendation
</h5>

<a href="<?= base_url('recommendation') ?>" class="btn btn-light btn-sm mt-2">
Open
</a>

</div>

</div>

<div class="col-md-3">

<div class="card card-box bg2 p-4">

<div class="icon">
📜
</div>

<h5 class="mt-3">
History
</h5>

<button class="btn btn-light btn-sm mt-2">
Coming Soon
</button>

</div>

</div>

<div class="col-md-3">

<div class="card card-box bg3 p-4">

<div class="icon">
🌦
</div>

<h5 class="mt-3">
Weather
</h5>

<button class="btn btn-light btn-sm mt-2">
Coming Soon
</button>

</div>

</div>

<div class="col-md-3">

<div class="card card-box bg4 p-4">

<div class="icon">
👤
</div>

<h5 class="mt-3">
My Profile
</h5>

<button class="btn btn-light btn-sm mt-2">
Coming Soon
</button>

</div>

</div>

</div>

</div>

</body>
</html>