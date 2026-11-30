<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Products</h1>
            <p class="lead text-muted mb-0">All farm products listed here</p>
        </div>
        <!-- Add New Product Button -->
        <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-success">Add New Product</a>
    </div>

    <!-- Flash messages -->
    <?php if(session('success')): ?>
        <div class="alert alert-success border-0 shadow-sm mb-3"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Hatch Date</th>
                        <th>Stock</th>
                        <th>Price (KES)</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $products ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3 fw-bold">#<?php echo e($product->id); ?></td>
                        <td>
                            <?php if($product->image): ?>
                                <!-- ✅ FIXED STORAGE URL (Handles database values gracefully) -->
                                <img loading="lazy" decoding="async" src="<?php echo e(asset('storage/' . $product->image)); ?>"
                                     alt="<?php echo e($product->name); ?>" 
                                     width="50" height="50" class="rounded border" style="object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-light rounded border d-flex align-items-center justify-content-center text-muted fw-bold" style="width: 50px; height: 50px; font-size: 11px;">
                                    NO IMG
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold"><?php echo e($product->name); ?></td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">
                                <?php echo e(Str::title(str_replace('_',' ',$product->type))); ?>

                            </span>
                        </td>
                        <td><?php echo e($product->hatch_date ? \Carbon\Carbon::parse($product->hatch_date)->format('M d, Y') : '-'); ?></td>
                        <td>
                            <?php if($product->stock <= 5): ?>
                                <span class="text-danger fw-bold"><?php echo e($product->stock); ?> <small>(Low)</small></span>
                            <?php else: ?>
                                <span class="text-dark"><?php echo e($product->stock); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold text-success">KES <?php echo e(number_format($product->price, 2)); ?></td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex gap-1">
                                <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="btn btn-info btn-sm text-white fw-medium">
                                    Edit
                                </a>
                                <form action="<?php echo e(route('admin.products.destroy', $product)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this product record permanently?')">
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
                            <i class="d-block mb-2 fs-3">🌾</i> No farm products added yet.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\amic_farm\resources\views/admin/products/index.blade.php ENDPATH**/ ?>