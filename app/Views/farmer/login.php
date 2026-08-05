<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CropAdvisor Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: linear-gradient(135deg,#2e7d32,#66bb6a);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Arial,sans-serif;
        }

        .login-card{
            width:420px;
            background:#fff;
            border-radius:20px;
            padding:35px;
            box-shadow:0 15px 40px rgba(0,0,0,.25);
        }

        .logo{
            font-size:45px;
        }

        h2{
            color:#2e7d32;
            font-weight:bold;
        }

        .btn-success{
            border-radius:30px;
            padding:10px;
        }

        .radio-box{
            display:flex;
            justify-content:center;
            gap:25px;
            margin-bottom:20px;
        }

        .form-control{
            border-radius:12px;
        }
    </style>

</head>

<body>

<div class="login-card">

<div class="text-center mb-4">
<div class="logo">🌾</div>
<h2>CropAdvisor</h2>
<p class="text-muted">Smart Agriculture System</p>
</div>

<div class="radio-box">

<div>
<input type="radio" id="farmer" name="userType" checked onclick="changeLogin()">
<label for="farmer"><b>Farmer</b></label>
</div>

<div>
<input type="radio" id="admin" name="userType" onclick="changeLogin()">
<label for="admin"><b>Admin</b></label>
</div>

</div>

<h4 id="title" class="text-center mb-3">Farmer Login</h4>

<form id="loginForm" method="post" action="<?= base_url('/check-login') ?>">

<div class="mb-3">
<input
type="email"
class="form-control"
name="email"
placeholder="Enter Email"
required>
</div>

<div class="mb-3">
<input
type="password"
class="form-control"
name="password"
placeholder="Enter Password"
required>
</div>

<button class="btn btn-success w-100">
Login
</button>

</form>

<div class="text-center mt-3">
<a href="<?= base_url('/register') ?>">
New Farmer? Register Here
</a>
</div>

</div>

<script>

function changeLogin(){

let form=document.getElementById("loginForm");
let title=document.getElementById("title");

if(document.getElementById("admin").checked){

title.innerHTML="Admin Login";

form.action="<?= base_url('/admin/check-login') ?>";

}
else{

title.innerHTML="Farmer Login";

form.action="<?= base_url('/check-login') ?>";

}

}

</script>

</body>
</html>