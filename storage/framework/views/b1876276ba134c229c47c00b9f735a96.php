<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AMIC Farm</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Background image */
        .bg-landing {
            background: url('<?php echo e(asset("storage/images/amic.jpg")); ?>') no-repeat center center;
            background-size: cover;
            height: 100vh;
            position: relative;
        }

        /* Overlay for readability */
        .bg-landing::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.55);
        }

        /* Navbar */
        .navbar-custom {
            position: absolute;
            top: 0;
            width: 100%;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 2;
        }

        .navbar-custom a {
            color: #fff;
            margin-left: 20px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar-custom a:hover {
            color: #ffc107;
        }

        .logo {
            height: 55px;
        }

        /* Center content */
        .landing-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
            text-align: center;
            color: #fff;
        }

        .landing-content h1 {
            font-size: 4rem;
            font-weight: bold;
        }

        .landing-content p {
            font-size: 1.4rem;
            margin: 20px 0;
        }

        .landing-content .btn {
            padding: 12px 25px;
            font-size: 1.1rem;
            margin: 5px;
            border-radius: 8px;
        }

        /* About section */
        #about {
            padding: 60px 20px;
        }

        /* Responsive */
        @media(max-width:768px){
            .landing-content h1 { font-size: 2.3rem; }
            .landing-content p { font-size: 1rem; }

            .navbar-custom {
                flex-direction: column;
                padding: 15px;
            }

            .navbar-custom a {
                display: block;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>

<div class="bg-landing">

    <!-- Navbar -->
    <div class="navbar-custom">
        <div>
            <img src="<?php echo e(asset('storage/images/amic-logo.png')); ?>" alt="AMIC Farm Logo" class="logo">
        </div>

        <div>
            <a href="<?php echo e(route('orders.catalog')); ?>">Place Order</a>
            <a href="<?php echo e(route('orders.track')); ?>">Track Your Order</a>
            <a href="<?php echo e(route('login')); ?>">Staff Login</a>
            <a href="#about">About Us</a>
        </div>
    </div>

    <!-- Content -->
    <div class="landing-content">
        <h1>Welcome to AMIC Farm</h1>
        <p>Fresh chicks, eggs, feeds, and vaccinations for your farm</p>

        <a href="<?php echo e(route('orders.catalog')); ?>" class="btn btn-success">Browse Products & Place Order</a>
        
    </div>

</div>

<!-- About Section -->
<section id="about" class="bg-light text-dark text-center">
    <div class="container">
        <h2>About AMIC Farm</h2>
        <p class="lead">
            AMIC Farm is your trusted partner for poultry farming solutions.
            We provide high-quality chicks, feeds, and vaccination services to ensure your farm thrives.
        </p>
    </div>
</section>

</body>
</html>
<?php /**PATH C:\Users\USER\amic_farm\resources\views/landing.blade.php ENDPATH**/ ?>