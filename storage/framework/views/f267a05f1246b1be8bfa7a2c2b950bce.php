<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Admin Dashboard</h1>
    <p class="lead">Welcome Amic Farm</p>

    <hr class="my-4">

    <!-- Products Grid -->
    <h3 class="mb-3">All Products</h3>
    <div class="row g-4">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-12 col-sm-6 col-xl-3">
                <a href="<?php echo e(route('admin.products.edit', $product)); ?>" class="text-decoration-none">
                    <div class="card h-100 shadow-sm border-0 rounded-3 hover-scale">
                        <?php if($product->image): ?>
                            <!-- ✅ FIXED STORAGE URL (Removed the duplicate 'images/' segment) -->
                            <img loading="lazy" decoding="async" src="<?php echo e(asset('storage/' . $product->image)); ?>"
                                 class="card-img-top" 
                                 style="height: 150px; object-fit: cover;"
                                 alt="<?php echo e($product->name); ?>">
                        <?php else: ?>
                            <!-- Fallback UI if an image is missing -->
                            <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted card-img-top" style="height: 150px;">
                                <span class="fw-bold text-uppercase small">No Image Attached</span>
                            </div>
                        <?php endif; ?>
                        <div class="card-body text-center">
                            <h6 class="card-title text-dark fw-semibold mb-0"><?php echo e(Str::title(str_replace('_',' ',$product->name))); ?></h6>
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
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
.card-img-top {
    border-top-left-radius: 0.5rem !important;
    border-top-right-radius: 0.5rem !important;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\amic_farm\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>