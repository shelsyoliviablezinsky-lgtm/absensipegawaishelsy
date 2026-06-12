<!DOCTYPE html>

<html lang="id">

<head>

```
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

    body{
        background:linear-gradient(135deg,#1e3a8a,#2563eb);
        height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        font-family:Arial,sans-serif;
    }

    .login-box{
        width:420px;
        background:#fff;
        padding:40px;
        border-radius:20px;
        box-shadow:0 15px 35px rgba(0,0,0,.2);
    }

    .logo{
        font-size:60px;
        text-align:center;
        margin-bottom:15px;
    }

</style>
```

</head>

<body>

<div class="login-box">

```
<div class="logo">
    👨‍💼
</div>

<h2 class="text-center mb-4">
    Login Administrator
</h2>

<form action="/dashboard" method="GET">

    <div class="mb-3">

        <label class="form-label">
            Username
        </label>

        <input
            type="text"
            class="form-control"
            placeholder="Masukkan Username"
            required>

    </div>

    <div class="mb-4">

        <label class="form-label">
            Password
        </label>

        <input
            type="password"
            class="form-control"
            placeholder="Masukkan Password"
            required>

    </div>

    <button
        type="submit"
        class="btn btn-primary w-100">

        Login

    </button>

</form>

<hr>

<div class="text-center">

    <a href="/login-pegawai"
       class="text-decoration-none">

        Login Sebagai Pegawai

    </a>

</div>
```

</div>

</body>
</html>
