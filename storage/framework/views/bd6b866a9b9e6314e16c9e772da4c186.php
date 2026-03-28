

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Admin Dashboard</h1>
    <p class="lead">Welcome Amic Farm</p>

    <hr class="my-4">

    <!-- Products Grid -->
    <h3 class="mb-3">All Products</h3>
    <div class="row g-4">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-3">
                <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="text-decoration-none">
                    <div class="card h-100 shadow-sm border-0 rounded-3 hover-scale">
                        <img src="<?php echo e(asset('storage/images/' . $product->image)); ?>" 
                             class="card-img-top rounded-top-3" 
                             style="height: 150px; object-fit: cover;"
                             alt="<?php echo e($product->name); ?>">
                        <div class="card-body text-center">
                            <h6 class="card-title"><?php echo e(Str::title(str_replace('_',' ',$product->name))); ?></h6>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <p class="text-muted">No products available.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Extra CSS for hover effect -->
<style>
.hover-scale {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-scale:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 25px rgba(0,0,0,0.2);
}
.card-img-top {
    border-top-left-radius: 0.75rem;
    border-top-right-radius: 0.75rem;
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\amic-farm\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>