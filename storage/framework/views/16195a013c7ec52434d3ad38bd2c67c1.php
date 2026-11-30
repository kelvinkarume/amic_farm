<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AMIC Farm Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/theme.css')); ?>?v=2" rel="stylesheet">
    <script src="<?php echo e(asset('js/theme.js')); ?>?v=2"></script>

    <style>
        body { margin: 0; display: flex; min-height: 100vh; }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            background-color: #343a40;
            color: white;
            padding: 20px;
            overflow-y: auto;
        }

        .sidebar h4 { margin-bottom: 20px; text-align: center; }
        .sidebar a {
            color: white; display: block; padding: 12px; text-decoration: none;
            margin-bottom: 8px; border-radius: 6px; transition: 0.3s; font-weight: 500;
        }
        .sidebar a:hover { background-color: #495057; }
        .sidebar a.active { background-color: #0d6efd; }
        .content { margin-left: 240px; padding: 25px; width: 100%; }
        .logout-btn { margin-top: 20px; }
        @media (max-width: 767.98px) {
            body { display: block; }
            .sidebar {
                z-index: 1030;
                position: sticky;
                top: 0;
                display: flex;
                align-items: center;
                gap: 6px;
                width: 100%;
                height: auto;
                padding: 8px 10px;
                overflow-x: auto;
                white-space: nowrap;
                box-shadow: 0 2px 10px rgba(0, 0, 0, .15);
                -webkit-overflow-scrolling: touch;
            }
            .sidebar h4 { flex: 0 0 auto; margin: 0 6px 0 0; font-size: 1rem; }
            .sidebar a { flex: 0 0 auto; margin: 0; padding: 10px; font-size: .9rem; }
            .sidebar form { flex: 0 0 auto; }
            .sidebar .logout-btn { margin: 0; }
            .content { width: 100%; margin-left: 0; padding: 16px 12px; }
            .content > .container { max-width: 100%; padding-right: 0; padding-left: 0; }
            .table-responsive { -webkit-overflow-scrolling: touch; }
            h1, h2, h3 { overflow-wrap: anywhere; }
            .btn { min-height: 40px; }
        }
    </style>
</head>

<body>
<div class="global-theme-control"><?php if (isset($component)) { $__componentOriginal2090438866f3dcdb76cd8b070bcc302d = $component; } ?>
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
<?php endif; ?></div>
<div class="sidebar">
    <h4>AMIC Farm Admin</h4>

    <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">Dashboard</a>
    <a href="<?php echo e(route('admin.products.index')); ?>" class="<?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>">Products</a>
    <a href="<?php echo e(route('admin.orders.index')); ?>" class="<?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>">Orders</a>
    <a href="<?php echo e(route('admin.vaccinations.index')); ?>" class="<?php echo e(request()->routeIs('admin.vaccinations.*') ? 'active' : ''); ?>">Vaccinations</a>
    <a href="<?php echo e(route('admin.sales.index')); ?>" class="<?php echo e(request()->routeIs('admin.sales.*') ? 'active' : ''); ?>">Sales</a>
    <a href="<?php echo e(route('admin.expenses.index')); ?>" class="<?php echo e(request()->routeIs('admin.expenses.*') ? 'active' : ''); ?>">Expenses</a>

    <form method="POST" action="<?php echo e(route('logout')); ?>">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-danger w-100 logout-btn">Logout</button>
    </form>
</div>

<div class="content">
    <?php echo $__env->yieldContent('content'); ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\Users\USER\amic_farm\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>