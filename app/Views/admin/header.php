<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>CropAdvisor Admin Panel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.navbar{
    height:65px;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-success px-4">

<a class="navbar-brand fw-bold" href="#">
🌱 CropAdvisor Admin
</a>

<div class="text-white">

Welcome,
<b><?= session()->get('admin_name'); ?></b>

<a href="/admin/logout" class="btn btn-light btn-sm ms-3">
Logout
</a>

</div>

</nav>