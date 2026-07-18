<?php $__env->startSection('content'); ?>
<div class="container py-2">
    <!-- Welcome Header banner -->
    <div class="p-4 mb-4 bg-light border rounded-3 shadow-sm d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="display-6 fw-bold mb-1">Customer Dashboard</h1>
            <p class="lead text-muted mb-0">Welcome back to Amic Farm, <span class="text-primary fw-semibold"><?php echo e(auth()->user()->name); ?></span> </p>
        </div>
        <div class="fs-1 pe-2"></div>
    </div>

    <!-- Quick Stats Metric Rows -->
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 bg-primary text-white h-100">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase small fw-bold text-white-50 mb-2">Total Orders Placed</h6>
                        <h2 class="mb-0 fw-bold"><?php echo e($orders->count() ?? 0); ?></h2>
                    </div>
                    <div class="fs-1 opacity-50"></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 bg-warning text-dark h-100">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase small fw-bold text-muted mb-2">Pending Deliveries</h6>
                        <h2 class="mb-0 fw-bold"><?php echo e($orders->where('status', 'pending')->count() ?? 0); ?></h2>
                    </div>
                    <div class="fs-1 opacity-50"></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 bg-success text-white h-100">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase small fw-bold text-white-50 mb-2">Total Expenditures</h6>
                        <h2 class="mb-0 fw-bold">KES <?php echo e(number_format($orders->sum('total_amount') ?? 0, 2)); ?></h2>
                    </div>
                    <div class="fs-1 opacity-50"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Shop Categories Navigation Navigation -->
    <h4 class="mb-3 fw-bold">Explore Our Farm Products</h4>
    <div class="row g-3 mb-5 text-center">
        <div class="col-6 col-md-3">
            <a href="<?php echo e(route('user.products.index', ['category' => 'chicken'])); ?>" class="text-decoration-none text-dark">
                <div class="card border border-light shadow-sm p-4 h-100 hover-scale bg-white rounded-3">
                    <div class="fs-2 mb-2">🐓</div>
                    <h6 class="fw-bold mb-0">Poultry & Chicks</h6>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?php echo e(route('user.products.index', ['category' => 'egg'])); ?>" class="text-decoration-none text-dark">
                <div class="card border border-light shadow-sm p-4 h-100 hover-scale bg-white rounded-3">
                    <div class="fs-2 mb-2">🥚</div>
                    <h6 class="fw-bold mb-0">Fresh Eggs</h6>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?php echo e(route('user.products.index', ['category' => 'feed'])); ?>" class="text-decoration-none text-dark">
                <div class="card border border-light shadow-sm p-4 h-100 hover-scale bg-white rounded-3">
                    <div class="fs-2 mb-2">🌾</div>
                    <h6 class="fw-bold mb-0">Quality Feeds</h6>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="<?php echo e(route('user.products.index', ['category' => 'vaccination'])); ?>" class="text-decoration-none text-dark">
                <div class="card border border-light shadow-sm p-4 h-100 hover-scale bg-white rounded-3">
                    <div class="fs-2 mb-2">🧪</div>
                    <h6 class="fw-bold mb-0">Vaccinations</h6>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Order Snapshot Summary Section -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Your Recent Orders</h4>
        <a href="<?php echo e(route('user.orders.index')); ?>" class="btn btn-sm btn-outline-primary fw-medium rounded-pill px-3">
            View All Orders →
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3 py-3">Product Info</th>
                        <th>Qty</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders->take(4) ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3 py-3">
                            <div class="d-flex align-items-center">
                                <?php if($order->product && $order->product->image): ?>
                                    <img src="<?php echo e(asset('storage/' . $order->product->image)); ?>" 
                                         alt="" width="40" height="40" class="rounded border me-2 style-cover">
                                <?php else: ?>
                                    <div class="bg-light rounded border d-flex align-items-center justify-content-center text-muted me-2" style="width: 40px; height: 40px; font-size: 10px;">
                                        🌾
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <span class="d-block fw-semibold text-dark">
                                        <?php echo e($order->product ? Str::title(str_replace('_',' ',$order->product->name)) : 'Product Unavailable'); ?>

                                    </span>
                                </div>
                            </div>
                        </td>
                        <td><?php echo e($order->quantity); ?></td>
                        <td class="fw-bold text-success">KES <?php echo e(number_format($order->total_amount, 2)); ?></td>
                        <td>
                            <?php if($order->status == 'pending'): ?>
                                <span class="badge bg-warning-subtle text-warning border px-2 py-1 rounded">Pending</span>
                            <?php else: ?>
                                <span class="badge bg-success-subtle text-success border px-2 py-1 rounded">Delivered</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-3 text-muted small">
                            <?php echo e($order->created_at ? $order->created_at->format('M d, Y') : '-'); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            You haven't made any transactions yet. Use the category filters above to pick your first purchase!
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Extra styles for interactivity -->
<style>
.hover-scale {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.hover-scale:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
}
.style-cover {
    object-fit: cover;
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\amic_farm\resources\views/user/dashboard.blade.php ENDPATH**/ ?>