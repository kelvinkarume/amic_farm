

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1 class="mb-4">Sales Overview</h1>

    <!-- Filter Buttons -->
    <div class="mb-3">
        <a href="<?php echo e(route('admin.sales.index', ['filter' => 'all'])); ?>" 
           class="btn <?php echo e($filter === 'all' ? 'btn-secondary' : 'btn-outline-secondary'); ?> btn-sm">All Time</a>
        <a href="<?php echo e(route('admin.sales.index', ['filter' => 'week'])); ?>" 
           class="btn <?php echo e($filter === 'week' ? 'btn-primary' : 'btn-outline-primary'); ?> btn-sm">This Week</a>
        <a href="<?php echo e(route('admin.sales.index', ['filter' => 'month'])); ?>" 
           class="btn <?php echo e($filter === 'month' ? 'btn-success' : 'btn-outline-success'); ?> btn-sm">This Month</a>
    </div>

    <!-- Total Sales -->
    <div class="mb-4">
        <h4>Total Sales: <span class="text-success">KES <?php echo e(number_format($totalSales, 2)); ?></span></h4>
    </div>

    <!-- Sales Table -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total Amount</th>
                <th>Delivered On</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($order->id); ?></td>
                <td><?php echo e($order->customer_name); ?></td>
                <td><?php echo e($order->phone); ?></td>
                <td>
                    <?php if($order->product): ?>
                        <img src="<?php echo e(asset('storage/images/' . $order->product->image)); ?>" width="50" class="me-1" alt="<?php echo e($order->product->name); ?>">
                        <?php echo e(Str::title(str_replace('_', ' ', $order->product->name))); ?>

                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
                <td><?php echo e($order->quantity ?? 1); ?></td>
                <td>KES <?php echo e(number_format($order->total_amount, 2)); ?></td>
                <td><?php echo e($order->updated_at->format('d M, Y')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="text-center text-muted">No delivered orders found.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\amic-farm\resources\views/admin/sales/index.blade.php ENDPATH**/ ?>