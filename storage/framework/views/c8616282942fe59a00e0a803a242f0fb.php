

<?php $__env->startSection('content'); ?>
<div class="container">
    <h2 class="mb-4">My Orders</h2>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm rounded-3">
                    <?php if($order->product): ?>
                        <img src="<?php echo e(asset('storage/images/' . $order->product->image)); ?>" 
                             class="card-img-top" 
                             style="height: 180px; object-fit: cover;" 
                             alt="<?php echo e($order->product->name); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo e(Str::title(str_replace('_',' ',$order->product->name))); ?></h5>
                            <p>Quantity: <?php echo e($order->quantity); ?></p>
                            <p>Price (per unit): KES <?php echo e(number_format($order->product->price, 2)); ?></p>
                            <p><strong>Total: KES <?php echo e(number_format($order->total_amount, 2)); ?></strong></p> <!-- ✅ Total added -->
                            <p>Status: 
                                <?php if($order->status == 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Delivered</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="card-body text-center">
                            <h5 class="card-title text-danger">Product not available</h5>
                            <p>Quantity: <?php echo e($order->quantity); ?></p>
                            <p>Status: 
                                <?php if($order->status == 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Delivered</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <p class="text-center">No orders yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\amic-farm\resources\views/user/orders/index.blade.php ENDPATH**/ ?>