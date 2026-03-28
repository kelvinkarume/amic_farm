

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Order #<?php echo e($order->id); ?></h1>
    <p>Customer: <?php echo e($order->customer_name); ?></p>
    <p>Phone: <?php echo e($order->phone); ?></p>
    <p>Total: KES <?php echo e($order->total_amount); ?></p>
    <p>Status: <?php echo e($order->status); ?></p>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\amic-farm\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>