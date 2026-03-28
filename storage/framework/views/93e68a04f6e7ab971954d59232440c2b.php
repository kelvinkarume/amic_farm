

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Add Vaccination</h1>

    <form action="<?php echo e(route('admin.vaccinations.store')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <!-- Chick/Chicken Select -->
        <div class="mb-3">
            <label for="product_id" class="form-label">Chick/Chicken</label>
            <select name="product_id" id="product_id" class="form-select" required>
                <option value="">-- Select --</option>
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($product->id); ?>"><?php echo e($product->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <!-- Vaccine Name -->
        <div class="mb-3">
            <label for="vaccine_name" class="form-label">Vaccine Name</label>
            <input type="text" name="vaccine_name" id="vaccine_name" class="form-control" required>
        </div>

        <!-- Price -->
        <div class="mb-3">
            <label for="price" class="form-label">Price (KES)</label>
            <input type="number" name="price" id="price" class="form-control" step="0.01" min="0" required>
        </div>

        <!-- Date Given -->
        <div class="mb-3">
            <label for="date_given" class="form-label">Date Given</label>
            <input type="date" name="date_given" id="date_given" class="form-control" required>
        </div>

        <!-- Next Due -->
        <div class="mb-3">
            <label for="next_due" class="form-label">Next Due (optional)</label>
            <input type="date" name="next_due" id="next_due" class="form-control">
        </div>

        <!-- Image -->
        <div class="mb-3">
            <label for="image" class="form-label">Vaccination Image (optional)</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
        </div>

        <!-- Notes -->
        <div class="mb-3">
            <label for="notes" class="form-label">Notes (optional)</label>
            <textarea name="notes" id="notes" class="form-control" rows="3"></textarea>
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-success">Save Vaccination</button>
        <a href="<?php echo e(route('admin.vaccinations.index')); ?>" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\amic-farm\resources\views/admin/vaccinations/create.blade.php ENDPATH**/ ?>