<!DOCTYPE html>
<html>
<head>
    <title>CropAdvisor Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:linear-gradient(135deg,#2e7d32,#66bb6a);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Arial,sans-serif;
        }

        .login-card{
            width:430px;
            background:#fff;
            border-radius:20px;
            padding:35px;
            box-shadow:0 10px 30px rgba(0,0,0,.2);
        }

        .title{
            text-align:center;
            color:#2e7d32;
            font-weight:bold;
            margin-bottom:20px;
        }

        .btn-success{
            width:100%;
            border-radius:30px;
        }

        .radio-box{
            text-align:center;
            margin-bottom:20px;
        }

        .register{
            text-align:center;
            margin-top:15px;
        }
    </style>

</head>

<body>

<div class="login-card">

<h2 class="title">🌾 CropAdvisor</h2>

<h5 class="text-center mb-4" id="loginTitle">Farmer Login</h5>

<div class="radio-box">

<label class="me-4">
<input type="radio" name="type" value="farmer" checked onclick="changeLogin()">
Farmer
</label>

<label>
<input type="radio" name="type" value="admin" onclick="changeLogin()">
Admin
</label>

</div>

<form id="loginForm" action="<?= base_url('check-login') ?>" method="post">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-success">
Login
</button>

<div class="register" id="registerLink">
<a href="<?= base_url('register') ?>">
New Farmer? Register
</a>
</div>

</form>

</div>

<script>

function changeLogin(){

let type=document.querySelector('input[name="type"]:checked').value;

let form=document.getElementById("loginForm");

let title=document.getElementById("loginTitle");

let register=document.getElementById("registerLink");

if(type=="admin"){

form.action="<?= base_url('admin/check-login') ?>";

title.innerHTML="Admin Login";

register.style.display="none";

}else{

form.action="<?= base_url('check-login') ?>";

title.innerHTML="Farmer Login";

register.style.display="block";

}

}

</script>

</body>
</html>