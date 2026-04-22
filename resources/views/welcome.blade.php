<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f5f0e6, #e8dccb);
            font-family: 'Poppins', sans-serif;
            height: 100vh;
        }

        .welcome-box {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .card {
            padding: 40px;
            border-radius: 20px;
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .btn-custom {
            background-color: #6c5ce7;
            color: white;
            border-radius: 10px;
            padding: 10px 20px;
        }

        .btn-custom:hover {
            background-color: #5a4bd1;
            color: white;
        }
    </style>
</head>
<body>

<div class="welcome-box">
    <div class="card">
        <h1>Selamat Datang</h1>
        <p>Di Sistem Laundry genz</p>
        <p>Silakan login untuk mengisi data</p>

        <a href="{{ route('login') }}" class="btn btn-custom mt-3">
            Login
        </a>
    </div>
</div>

</body>
</html>