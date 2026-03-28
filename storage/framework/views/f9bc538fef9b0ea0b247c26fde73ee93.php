<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AMIC Farm Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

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
    </style>
</head>

<body>
<div class="sidebar">
    <h4>AMIC Farm Admin</h4>

    <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">Dashboard</a>
    <a href="<?php echo e(route('admin.products.index')); ?>" class="<?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>">Products</a>
    <a href="<?php echo e(route('admin.orders.index')); ?>" class="<?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>">Orders</a>
    <a href="<?php echo e(route('admin.vaccinations.index')); ?>" class="<?php echo e(request()->routeIs('admin.vaccinations.*') ? 'active' : ''); ?>">Vaccinations</a>
    <a href="<?php echo e(route('admin.sales.index')); ?>" class="<?php echo e(request()->routeIs('admin.sales.*') ? 'active' : ''); ?>">Sales</a>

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
</html><?php /**PATH C:\xampp\htdocs\amic-farm\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>