

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Customer Dashboard</h1>
    <p>Welcome, <?php echo e(auth()->user()->name); ?> 👤</p>

    <div class="row g-4 mt-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Browse Products</h5>
                    <p class="card-text">View all chicks, eggs, big chickens, feeds, and vaccines</p>
                    <a href="<?php echo e(route('user.orders.create')); ?>" class="btn btn-light">Order Now</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">My Orders</h5>
                    <p class="card-text">Track your order status and history</p>
                    <a href="<?php echo e(route('user.orders.index')); ?>" class="btn btn-light">View Orders</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\amic-farm\resources\views/user/dashboard.blade.php ENDPATH**/ ?>