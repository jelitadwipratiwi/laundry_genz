<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f5f0e6, #e8dccb);
            font-family: 'Poppins', sans-serif;
            height: 100vh;
        }

        .register-box {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 400px;
            padding: 30px;
            border-radius: 20px;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .btn-custom {
            background-color: #6c5ce7;
            color: white;
            border-radius: 10px;
        }

        .btn-custom:hover {
            background-color: #5a4bd1;
            color: white;
        }
    </style>
</head>
<body>

<div class="register-box">
    <div class="card">

        <h3 class="text-center mb-4">Register Customer</h3>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <!-- Nama -->
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <!-- Konfirmasi Password -->
            <div class="mb-3">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-custom w-100">
                Register
            </button>

        </form>

        <p class="text-center mt-3">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login</a>
        </p>

    </div>
</div>

</body>
</html>