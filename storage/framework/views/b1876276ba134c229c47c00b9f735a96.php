<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AMIC Farm</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/theme.css')); ?>?v=2" rel="stylesheet">
    <script src="<?php echo e(asset('js/theme.js')); ?>?v=2"></script>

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
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            z-index: 2;
        }

        .navbar-custom .center-links a {
            color: #fff;
            margin: 0 12px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar-custom a:hover {
            color: #ffc107;
        }

        .center-links { display: flex; align-items: center; justify-content: center; white-space: nowrap; }
        .staff-actions { justify-self: end; display: flex; align-items: center; gap: 12px; }
        .staff-actions a { color: #fff; text-decoration: none; font-weight: 600; }
        .theme-toggle { color: #fff; }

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
                padding: 12px 14px;
                grid-template-columns: auto 1fr auto;
                gap: 8px;
            }

            .logo { height: 42px; }
            .center-links { flex-wrap: wrap; row-gap: 5px; }
            .navbar-custom .center-links a { margin: 0 6px; font-size: .9rem; }
            .staff-actions { gap: 6px; }
            .staff-actions a { font-size: .85rem; }
            .theme-toggle { padding: .2rem; }
        }
        @media(max-width:480px) {
            .navbar-custom { grid-template-columns: 1fr auto; }
            .navbar-custom > div:first-child { grid-column: 1; }
            .staff-actions { grid-column: 2; grid-row: 1; }
            .center-links { grid-column: 1 / -1; grid-row: 2; }
            .bg-landing { min-height: 620px; height: 100svh; }
            .landing-content { width: calc(100% - 30px); top: 57%; }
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

        <div class="center-links">
            <a href="<?php echo e(route('orders.catalog')); ?>">Place Order</a>
            <a href="<?php echo e(route('orders.track')); ?>">Track Your Order</a>
            <a href="#about">About Us</a>
        </div>
        <div class="staff-actions">
            <a href="<?php echo e(route('login')); ?>">Staff Sign In</a>
            <?php if (isset($component)) { $__componentOriginal2090438866f3dcdb76cd8b070bcc302d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2090438866f3dcdb76cd8b070bcc302d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.theme-toggle','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('theme-toggle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2090438866f3dcdb76cd8b070bcc302d)): ?>
<?php $attributes = $__attributesOriginal2090438866f3dcdb76cd8b070bcc302d; ?>
<?php unset($__attributesOriginal2090438866f3dcdb76cd8b070bcc302d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2090438866f3dcdb76cd8b070bcc302d)): ?>
<?php $component = $__componentOriginal2090438866f3dcdb76cd8b070bcc302d; ?>
<?php unset($__componentOriginal2090438866f3dcdb76cd8b070bcc302d); ?>
<?php endif; ?>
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