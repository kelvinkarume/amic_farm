

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Customer Dashboard</h1>
    <p>Welcome, <?php echo e(auth()->user()->name); ?> </p>

    
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\amic-farm\resources\views/user/dashboard.blade.php ENDPATH**/ ?>