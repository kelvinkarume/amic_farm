

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Products</h1>
    <p class="lead">All farm products listed here</p>

    <!-- Add New Product Button -->
    <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-success mb-3">Add New Product</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th> <!-- ✅ Added Image Column -->
                <th>Name</th>
                <th>Type</th>
                <th>Hatch Date</th>
                <th>Stock</th>
                <th>Price (KES)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $products ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($product->id); ?></td>
                <td>
                    <?php if($product->image): ?>
                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" width="50">
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
                <td><?php echo e($product->name); ?></td>
                <td><?php echo e(Str::title(str_replace('_',' ',$product->type))); ?></td>
                <td><?php echo e($product->hatch_date ?? '-'); ?></td>
                <td><?php echo e($product->stock); ?></td>
                <td><?php echo e(number_format($product->price, 2)); ?></td>
                <td>
                    <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="btn btn-info btn-sm mb-1">Edit</a>
                    <form action="<?php echo e(route('admin.products.destroy', $product)); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-danger btn-sm mb-1">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="8" class="text-center text-muted">No products found</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\amic-farm\resources\views/admin/products/index.blade.php ENDPATH**/ ?>