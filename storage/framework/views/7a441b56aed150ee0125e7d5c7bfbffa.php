<?php $__env->startSection('content'); ?>
<div class="container py-2">
    <h1 class="mb-4 fw-bold text-dark">Sales Overview</h1>

    <!-- Filter Buttons -->
    <div class="mb-4 d-flex gap-2">
        <a href="<?php echo e(route('admin.sales.index', ['filter' => 'all'])); ?>" 
           class="btn <?php echo e($filter === 'all' ? 'btn-secondary shadow-sm' : 'btn-outline-secondary'); ?> btn-sm rounded-pill px-3 fw-medium">All Time</a>
        <a href="<?php echo e(route('admin.sales.index', ['filter' => 'week'])); ?>" 
           class="btn <?php echo e($filter === 'week' ? 'btn-primary shadow-sm' : 'btn-outline-primary'); ?> btn-sm rounded-pill px-3 fw-medium">This Week</a>
        <a href="<?php echo e(route('admin.sales.index', ['filter' => 'month'])); ?>" 
           class="btn <?php echo e($filter === 'month' ? 'btn-success shadow-sm' : 'btn-outline-success'); ?> btn-sm rounded-pill px-3 fw-medium">This Month</a>
    </div>

    <!-- Total Sales KPI Card -->
    <div class="card border-0 shadow-sm bg-light mb-4 rounded-3 border-start border-success border-4">
        <div class="card-body p-3">
            <span class="text-uppercase small fw-bold text-muted d-block mb-1">Delivered Earnings Aggregate</span>
            <h3 class="mb-0 fw-bold text-success">KES <?php echo e(number_format($totalSales, 2)); ?></h3>
        </div>
    </div>

    <!-- Sales Table Container -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-hover">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3 py-3">Order ID</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Product Details</th>
                        <th>Qty</th>
                        <th>Total Amount</th>
                        <th class="pe-3">Delivered On</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3 fw-semibold text-muted">#<?php echo e($order->id); ?></td>
                        <td class="fw-medium text-dark"><?php echo e($order->customer_name); ?></td>
                        <td><a href="tel:<?php echo e($order->phone); ?>" class="text-decoration-none text-muted"><?php echo e($order->phone); ?></a></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <?php if($order->product): ?>
                                    <?php if($order->product->image): ?>
                                        <!-- ✅ FIXED STORAGE URL (Removed the duplicate 'images/' path prefix) -->
                                        <img loading="lazy" decoding="async" src="<?php echo e(asset('storage/' . $order->product->image)); ?>"
                                             alt="" width="38" height="38" class="rounded border style-cover me-2">
                                    <?php else: ?>
                                        <!-- Fallback thumbnail icon for missing image entry -->
                                        <div class="bg-secondary-subtle rounded border d-flex align-items-center justify-content-center text-muted me-2" style="width: 38px; height: 38px; font-size: 11px;">
                                            🌾
                                        </div>
                                    <?php endif; ?>
                                    <span class="fw-semibold text-dark">
                                        <?php echo e(Str::title(str_replace('_', ' ', $order->product->name))); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="text-danger small fw-medium">Product Discontinued</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td><?php echo e($order->quantity ?? 1); ?></td>
                        <td class="fw-bold text-success">KES <?php echo e(number_format($order->total_amount, 2)); ?></td>
                        <td class="pe-3 text-muted small">
                            <?php echo e($order->updated_at ? $order->updated_at->format('d M, Y') : '-'); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            📦 No delivered orders found matching this timeframe filter.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Extra utility CSS for layout table components -->
<style>
.style-cover {
    object-fit: cover;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\amic_farm\resources\views/admin/sales/index.blade.php ENDPATH**/ ?>