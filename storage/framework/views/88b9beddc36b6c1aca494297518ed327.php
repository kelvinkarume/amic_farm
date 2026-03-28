

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Add New Product</h1>
    <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-secondary mb-3">Back to Products</a>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('admin.products.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo e(old('name')); ?>" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Product Type</label>
            <select name="type" class="form-select" required>
                <option value="">Select type</option>
                <option value="chick" <?php echo e(old('type') == 'chick' ? 'selected' : ''); ?>>Chick</option>
                <option value="big_chicken" <?php echo e(old('type') == 'big_chicken' ? 'selected' : ''); ?>>Big Chicken</option>
                <option value="egg" <?php echo e(old('type') == 'egg' ? 'selected' : ''); ?>>Egg</option>
                <option value="feed" <?php echo e(old('type') == 'feed' ? 'selected' : ''); ?>>Feed</option>
                <option value="vaccine" <?php echo e(old('type') == 'vaccine' ? 'selected' : ''); ?>>Vaccine</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="hatch_date" class="form-label">Hatch Date (optional)</label>
            <input type="date" name="hatch_date" class="form-control" value="<?php echo e(old('hatch_date')); ?>">
            <small class="text-muted">Only for chicks or big chickens</small>
        </div>

        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="<?php echo e(old('stock', 0)); ?>" min="0" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price (KSh)</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo e(old('price', 0)); ?>" min="0" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?php echo e(old('description')); ?></textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Product Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-success">Create Product</button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\amic-farm\resources\views/admin/products/create.blade.php ENDPATH**/ ?>