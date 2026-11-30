<?php $__env->startSection('content'); ?>
<div class="container">
    <h1 class="mb-4">Orders Management</h1>

    <!-- Flash messages -->
    <?php if(session('success')): ?>
        <div class="alert alert-success border-0 shadow-sm mb-3"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <!-- Status Filters -->
    <div class="mb-4 d-flex gap-1 flex-wrap">
        <a href="<?php echo e(route('admin.orders.index')); ?>" 
           class="btn btn-sm <?php echo e(is_null($statusFilter) ? 'btn-secondary' : 'btn-outline-secondary'); ?>">
            All Orders
        </a>
        <a href="<?php echo e(route('admin.orders.index', ['status' => 'pending'])); ?>" 
           class="btn btn-sm <?php echo e($statusFilter === 'pending' ? 'btn-warning text-dark' : 'btn-outline-warning text-dark'); ?>">
            Pending Payment
        </a>
        <a href="<?php echo e(route('admin.orders.index', ['status' => 'pending_confirmation'])); ?>" class="btn btn-sm <?php echo e($statusFilter === 'pending_confirmation' ? 'btn-info' : 'btn-outline-info'); ?>">Cash Awaiting Confirmation</a>
        <a href="<?php echo e(route('admin.orders.index', ['status' => 'completed'])); ?>" 
           class="btn btn-sm <?php echo e($statusFilter === 'completed' ? 'btn-success' : 'btn-outline-success'); ?>">
            Paid (M-Pesa)
        </a>
        <a href="<?php echo e(route('admin.orders.index', ['status' => 'delivered'])); ?>" 
           class="btn btn-sm <?php echo e($statusFilter === 'delivered' ? 'btn-primary' : 'btn-outline-primary'); ?>">
            Delivered
        </a>
        <a href="<?php echo e(route('admin.orders.index', ['status' => 'failed'])); ?>" 
           class="btn btn-sm <?php echo e($statusFilter === 'failed' ? 'btn-danger' : 'btn-outline-danger'); ?>">
            Failed
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">ID</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Products / Payment</th>
                        <th class="text-center">Qty</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3 fw-bold">#<?php echo e($order->id); ?></td>
                        <td><?php echo e($order->customer_name); ?></td>
                        <td><code><?php echo e($order->phone); ?></code></td>
                        <td>
                            <?php if($order->items->isNotEmpty()): ?>
                                <div class="fw-semibold"><?php echo e($order->items->pluck('product_name')->join(', ')); ?></div>
                                <small class="text-muted"><?php echo e(strtoupper($order->payment_method ?? 'legacy')); ?> · Code <?php echo e($order->tracking_code ?? '—'); ?></small>
                                <?php if($order->mpesa_receipt_number): ?><small class="text-muted d-block">Receipt: <?php echo e($order->mpesa_receipt_number); ?></small><?php endif; ?>
                            <?php elseif($order->product): ?>
                                <div class="d-flex align-items-center">
                                    <?php if($order->product->image): ?>
                                        <img loading="lazy" decoding="async" src="<?php echo e(asset('storage/' . $order->product->image)); ?>"
                                             alt="<?php echo e($order->product->name); ?>" 
                                             width="40" height="40" class="rounded me-2 border style-cover">
                                    <?php endif; ?>
                                    <div>
                                        <span class="d-block fw-semibold"><?php echo e(ucfirst(str_replace('_',' ',$order->product->name))); ?></span>
                                        <?php if($order->mpesa_receipt_number): ?>
                                            <small class="text-muted d-block">Receipt: <strong class="text-dark"><?php echo e($order->mpesa_receipt_number); ?></strong></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center"><?php echo e($order->quantity ?? 1); ?></td>
                        <td class="fw-bold text-success">KES <?php echo e(number_format($order->total_amount, 2)); ?></td>
                        <td>
                            <?php if($order->status == 'pending_confirmation'): ?>
                                <span class="badge bg-info text-dark rounded-pill">Cash: Awaiting Confirmation</span>
                            <?php elseif($order->status == 'pending'): ?>
                                <span class="badge bg-warning text-dark px-2.5 py-1.5 rounded-pill">Awaiting M-Pesa</span>
                            <?php elseif($order->status == 'completed'): ?>
                                <span class="badge bg-success px-2.5 py-1.5 rounded-pill">Paid via M-Pesa</span>
                            <?php elseif($order->status == 'delivered'): ?>
                                <span class="badge bg-primary px-2.5 py-1.5 rounded-pill">Delivered</span>
                            <?php elseif($order->status == 'failed'): ?>
                                <span class="badge bg-danger px-2.5 py-1.5 rounded-pill">Failed</span>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-pill"><?php echo e(ucfirst(str_replace('_', ' ', $order->status))); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1">
                                <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="btn btn-info btn-sm text-white fw-medium">
                                    View
                                </a>

                                <?php if($order->status === 'pending_confirmation'): ?>
                                    <form action="<?php echo e(route('admin.orders.update', $order)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                        <input type="hidden" name="status" value="completed">
                                        <button class="btn btn-success btn-sm fw-medium">Confirm Cash</button>
                                    </form>
                                <?php endif; ?>

                                <!-- Only paid orders can be marked as delivered. -->
                                <?php if($order->status === 'completed'): ?>
                                    <form action="<?php echo e(route('admin.orders.update', $order)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <input type="hidden" name="status" value="delivered">
                                        <button class="btn btn-success btn-sm fw-medium">
                                            Ship / Deliver
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <form action="<?php echo e(route('admin.orders.destroy', $order)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this order permanently?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-outline-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="d-block mb-2 fs-4">📦</i> No orders found matching this category.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .style-cover { object-fit: cover; }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\amic_farm\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>