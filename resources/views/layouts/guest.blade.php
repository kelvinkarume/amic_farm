<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AMIC Farm</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}?v=2" rel="stylesheet">
    <script src="{{ asset('js/theme.js') }}?v=2"></script>

    <style>
        body, html {
            margin: 0;
            height: 100%;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Full-screen background */
        body {
            background: url('{{ asset("storage/images/amic.jpg") }}') no-repeat center center;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Single card styling */
        .auth-card {
            width: 100%;
            max-width: 400px; /* slightly wider */
            min-height: 480px; /* reduced height */
            padding: 30px;
            border-radius: 15px;
            background: rgba(30, 60, 90, 0.7); /* bluish semi-transparent */
            backdrop-filter: blur(12px);
            color: #fff;
            box-shadow: 0 12px 30px rgba(0,0,0,0.35);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Logo */
        .auth-logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .auth-logo img {
            height: 65px;
        }

        /* Form styling */
        input.form-control {
            background: rgba(255,255,255,0.25);
            border: none;
            color: #fff;
        }

        input.form-control:focus {
            background: rgba(255,255,255,0.35);
            color: #fff;
            box-shadow: none;
        }

        label, a {
            color: #fff;
        }

        a.text-warning {
            color: #ffd966 !important;
        }

        /* Buttons */
        .btn-primary {
            background-color: #3b5998;
            border: none;
        }

        .btn-primary:hover {
            background-color: #2d4373;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
        }

        .btn-success:hover {
            background-color: #1e7e34;
        }

        /* Responsive tweaks */
        @media(max-width:768px){
            .auth-card {
                width: 90%;
                min-height: auto;
                padding: 20px;
            }

            .auth-logo img {
                height: 55px;
            }
        }
    </style>
</head>
<body>

<div class="global-theme-control"><x-theme-toggle /></div>

<div class="auth-card shadow-lg">

    <!-- Logo -->
    <div class="auth-logo">
        <a href="{{ route('landing') }}">
            <img src="{{ asset('storage/images/amic-logo.png') }}" alt="AMIC Farm">
        </a>
    </div>

    <!-- Page Content -->
    @yield('content')

</div>

</body>
</html>
