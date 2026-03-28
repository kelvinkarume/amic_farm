

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1 class="mb-4">Orders</h1>

    <!-- Flash messages -->
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <!-- Status Filter -->
    <div class="mb-3">
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-secondary btn-sm">All</a>

        <a href="<?php echo e(route('admin.orders.index', ['status' => 'pending'])); ?>" 
           class="btn btn-warning btn-sm">
            Pending
        </a>

        <a href="<?php echo e(route('admin.orders.index', ['status' => 'delivered'])); ?>" 
           class="btn btn-success btn-sm">
            Delivered
        </a>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($order->id); ?></td>
                <td><?php echo e($order->customer_name); ?></td>
                <td><?php echo e($order->phone); ?></td>

                <td>
                    <?php if($order->product && $order->product->image): ?>
                        <img src="<?php echo e(asset('storage/images/' . $order->product->image)); ?>" 
                             alt="<?php echo e($order->product->name); ?>" 
                             width="50" class="me-1">
                        <?php echo e(ucfirst(str_replace('_',' ',$order->product->name))); ?>

                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>

                <td><?php echo e($order->quantity ?? 1); ?></td>

                <td>KES <?php echo e(number_format($order->total_amount, 2)); ?></td>

                <td>
                    <?php if($order->status == 'pending'): ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                    <?php else: ?>
                        <span class="badge bg-success">Delivered</span>
                    <?php endif; ?>
                </td>

                <td>
                    <!-- ✅ FIXED ROUTES -->
                    <a href="<?php echo e(route('admin.orders.show', $order)); ?>" 
                       class="btn btn-info btn-sm mb-1">
                        View
                    </a>

                    <?php if($order->status == 'pending'): ?>
                        <form action="<?php echo e(route('admin.orders.update', $order)); ?>" 
                              method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <input type="hidden" name="status" value="delivered">
                            <button class="btn btn-success btn-sm mb-1">
                                Mark Delivered
                            </button>
                        </form>
                    <?php endif; ?>

                    <form action="<?php echo e(route('admin.orders.destroy', $order)); ?>" 
                          method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-danger btn-sm mb-1">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="8" class="text-center text-muted">
                    No orders found.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\amic-farm\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>