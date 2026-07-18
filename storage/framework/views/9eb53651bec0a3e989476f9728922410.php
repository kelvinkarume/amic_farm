

<?php $__env->startSection('content'); ?>
<div class="container" style="max-width: 800px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Edit Product: <?php echo e($product->name); ?></h2>
        <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-outline-secondary btn-sm">
            ← Back to List
        </a>
    </div>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-3 p-4">
        <form action="<?php echo e(route('admin.products.update', $product)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Product Name</label>
                <input type="text" id="name" name="name" class="form-control" value="<?php echo e(old('name', $product->name)); ?>" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="type" class="form-label fw-semibold">Product Type</label>
                    <select id="type" name="type" class="form-select" required>
                        <option value="chick" <?php echo e(old('type', $product->type) == 'chick' ? 'selected' : ''); ?>>Chick</option>
                        <option value="big_chicken" <?php echo e(old('type', $product->type) == 'big_chicken' ? 'selected' : ''); ?>>Big Chicken</option>
                        <option value="egg" <?php echo e(old('type', $product->type) == 'egg' ? 'selected' : ''); ?>>Egg</option>
                        <option value="feed" <?php echo e(old('type', $product->type) == 'feed' ? 'selected' : ''); ?>>Feed</option>
                        <option value="vaccine" <?php echo e(old('type', $product->type) == 'vaccine' ? 'selected' : ''); ?>>Vaccine</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="hatch_date" class="form-label fw-semibold">Hatch Date</label>
                    <input type="date" id="hatch_date" name="hatch_date" class="form-control" value="<?php echo e(old('hatch_date', $product->hatch_date)); ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="stock" class="form-label fw-semibold">Current Stock Level</label>
                    <input type="number" id="stock" name="stock" class="form-control" value="<?php echo e(old('stock', $product->stock)); ?>" min="0" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label fw-semibold">Price per Unit (KSh)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted">KES</span>
                        <input type="number" step="0.01" id="price" name="price" class="form-control" value="<?php echo e(old('price', $product->price)); ?>" min="0" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3"><?php echo e(old('description', $product->description)); ?></textarea>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label fw-semibold">Change Product Image</label>
                
                <?php if($product->image): ?>
                    <div class="mb-2 p-2 bg-light border rounded d-inline-flex align-items-center">
                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="Current image" width="60" class="rounded me-2">
                        <small class="text-muted">Current saved image preview</small>
                    </div>
                <?php endif; ?>
                
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary px-4 py-2 fw-medium">Update Product Records</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\amic_farm\resources\views/admin/products/edit.blade.php ENDPATH**/ ?>