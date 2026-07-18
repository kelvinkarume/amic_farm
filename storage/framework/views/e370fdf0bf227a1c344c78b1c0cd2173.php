<?php $__env->startSection('content'); ?>
<?php
    // Dynamic heading based on selected type
    if($category == 'feed') {
        $heading = 'Feeds';
    } elseif($category == 'vaccination') {
        $heading = 'Vaccinations';
    } else {
        $heading = 'Chicken Products';
    }
?>

<div class="container">

    <!-- Flash success message -->
    <?php if(session('success')): ?>
        <div class="alert alert-success my-3">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Flash warning message (e.g. STK push failed but order saved) -->
    <?php if(session('warning')): ?>
        <div class="alert alert-warning my-3">
            <?php echo e(session('warning')); ?>

        </div>
    <?php endif; ?>

    <!-- Flash error message (e.g. invalid phone configuration) -->
    <?php if(session('error')): ?>
        <div class="alert alert-danger my-3">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <!-- Global validation errors handler -->
    <?php if($errors->any()): ?>
        <div class="alert alert-danger my-3">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <h2 class="mb-4 text-capitalize"><?php echo e($heading); ?></h2>

    <div class="row g-4">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-3">
                <div class="card h-100 shadow-sm border-0 rounded-3 hover-scale">

                    <!-- Product image evaluation -->
                    <?php if($product->image): ?>
                        <!-- ✅ FIXED STORAGE URL (Removed the duplicate 'images/' path) -->
                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" 
                             class="card-img-top" 
                             style="height: 180px; object-fit: cover;"
                             alt="<?php echo e($product->name); ?>">
                    <?php else: ?>
                        <!-- Fallback gray box for missing store items -->
                        <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted card-img-top" style="height: 180px;">
                            <span class="fw-bold text-uppercase small">No Image Available</span>
                        </div>
                    <?php endif; ?>

                    <div class="card-body d-flex flex-column">
                        <!-- Product name -->
                        <h5 class="card-title text-dark fw-semibold"><?php echo e(Str::title(str_replace('_',' ',$product->name))); ?></h5>

                        <!-- Product price -->
                        <p class="card-text fw-bold text-success">KES <?php echo e(number_format($product->price, 2)); ?></p>

                        <!-- Order form -->
                        <form action="<?php echo e(route('user.orders.store')); ?>" method="POST" class="mt-auto">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">

                            <!-- Quantity Input -->
                            <div class="mb-2">
                                <label class="small text-muted fw-bold">Quantity</label>
                                <input type="number" name="quantity" class="form-control" 
                                       value="1" min="1" required>
                            </div>

                            <!-- M-Pesa Phone Input -->
                            <div class="mb-3">
                                <label class="small text-muted fw-bold">M-Pesa Phone Number</label>
                                <input type="text" name="phone" class="form-control" 
                                       placeholder="e.g. 0712345678" 
                                       value="<?php echo e(old('phone', Auth::user()->phone && Auth::user()->phone !== 'N/A' ? Auth::user()->phone : '')); ?>" 
                                       required>
                            </div>

                            <button class="btn btn-primary w-100 fw-bold">Pay via M-Pesa</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <p class="text-muted">No products available in this category.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Extra CSS for card effects -->
<style>
    /* Smooth hover scale effect */
    .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-scale:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 25px rgba(0,0,0,0.15) !important;
    }

    /* Rounded card images */
    .card-img-top {
        border-top-left-radius: 0.5rem !important;
        border-top-right-radius: 0.5rem !important;
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\amic_farm\resources\views/user/products/index.blade.php ENDPATH**/ ?>