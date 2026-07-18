<?php $__env->startSection('content'); ?>
<div class="container">
    <h2 class="mb-4">My Orders</h2>

    <?php if(session('success')): ?>
        <div class="alert alert-success border-0 shadow-sm mb-4"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-3">
                    <?php if($order->product): ?>
                        <?php if($order->product->image): ?>
                            <!-- ✅ FIXED STORAGE URL (Removed the duplicate 'images/' folder path) -->
                            <img src="<?php echo e(asset('storage/' . $order->product->image)); ?>" 
                                 class="card-img-top" 
                                 style="height: 180px; object-fit: cover;" 
                                 alt="<?php echo e($order->product->name); ?>">
                        <?php else: ?>
                            <!-- Fallback UI if the product is available but lacks a custom image -->
                            <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted card-img-top" style="height: 180px;">
                                <span class="fw-bold text-uppercase small">No Image Available</span>
                            </div>
                        <?php endif; ?>

                        <div class="card-body">
                            <h5 class="card-title text-dark fw-semibold mb-3"><?php echo e(Str::title(str_replace('_',' ',$order->product->name))); ?></h5>
                            
                            <p class="mb-2 text-muted">Quantity: <span class="text-dark fw-medium"><?php echo e($order->quantity); ?></span></p>
                            <p class="mb-2 text-muted">Price (per unit): <span class="text-dark fw-medium">KES <?php echo e(number_format($order->product->price, 2)); ?></span></p>
                            <p class="mb-3 text-muted">Total: <span class="text-success fw-bold">KES <?php echo e(number_format($order->total_amount, 2)); ?></span></p>
                            
                            <p class="mb-0 text-muted">Status: 
                                <?php if($order->status == 'pending'): ?>
                                    <span class="badge bg-warning-subtle text-warning border px-2 py-1 rounded">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success border px-2 py-1 rounded">Delivered</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <!-- Handle completely deleted/missing products safely -->
                        <div class="card-body text-center d-flex flex-column justify-content-center py-4">
                            <h5 class="card-title text-danger fw-semibold mb-3">Product Not Available</h5>
                            <p class="mb-2 text-muted">Quantity Ordered: <span class="text-dark fw-medium"><?php echo e($order->quantity); ?></span></p>
                            <p class="mb-3 text-muted">Status: 
                                <?php if($order->status == 'pending'): ?>
                                    <span class="badge bg-warning-subtle text-warning border px-2 py-1 rounded">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success border px-2 py-1 rounded">Delivered</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="text-center py-5 text-muted">
                    <p class="mb-0 fs-5">📦 You haven't placed any farm orders yet.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Extra layout styling -->
<style>
.card-img-top {
    border-top-left-radius: 0.5rem !important;
    border-top-right-radius: 0.5rem !important;
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\amic_farm\resources\views/user/orders/index.blade.php ENDPATH**/ ?>