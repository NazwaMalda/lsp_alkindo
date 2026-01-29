<!-- resources/views/under-construction.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>505 | Dalam Proses Development | LSP ALKINDO</title>

    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa; /* warna netral abu muda */
            color: #212529;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            height: 100vh;
            margin: 0;
            text-align: center;
        }

        .content img {
            width: 230px;
            margin-bottom: 25px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0); }
        }

        h1 {
            font-size: 2rem;
            font-weight: 600;
            color: #343a40;
        }

        p {
            font-size: 1.1rem;
            color: #6c757d;
        }

        .btn-home {
            margin-top: 25px;
            background: #0d6efd;
            color: white;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 30px;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-home:hover {
            background: #0b5ed7;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }

        footer {
            position: absolute;
            bottom: 20px;
            font-size: 0.9rem;
            color: #adb5bd;
        }
    </style>
</head>
<body>
    <div class="content">
        <h1>505 | Halaman Dalam Proses Development</h1>
        <p>Kami sedang memperbarui sistem agar pengalaman Anda menjadi lebih baik.<br>Mohon tunggu sebentar</p>
    </div>
</body>
</html>
