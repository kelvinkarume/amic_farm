<?php $__env->startSection('content'); ?>
<div class="container py-2" style="max-width: 800px;">
    <div class="mb-4">
        <h1 class="fw-bold text-dark mb-1">Add Vaccination Log</h1>
        <p class="text-muted">Register administered medical items or scheduling benchmarks</p>
    </div>

    <div class="card border-0 shadow-sm rounded-3 p-2 bg-white">
        <div class="card-body">
            <form action="<?php echo e(route('admin.vaccinations.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <!-- Chick/Chicken Select -->
                <div class="mb-3">
                    <label for="product_id" class="form-label fw-semibold text-muted small text-uppercase">Target Poultry Product</label>
                    <select name="product_id" id="product_id" class="form-select <?php $__errorArgs = ['product_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <option value="">-- Choose Stock Category --</option>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($product->id); ?>" <?php echo e(old('product_id') == $product->id ? 'selected' : ''); ?>>
                                <?php echo e(Str::title(str_replace('_',' ',$product->name))); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['product_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="row">
                    <!-- Vaccine Name -->
                    <div class="col-md-6 mb-3">
                        <label for="vaccine_name" class="form-label fw-semibold text-muted small text-uppercase">Vaccine Nomenclature Name</label>
                        <input type="text" name="vaccine_name" id="vaccine_name" 
                               class="form-control <?php $__errorArgs = ['vaccine_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               placeholder="e.g. Gumboro, Newcastle" value="<?php echo e(old('vaccine_name')); ?>" required>
                        <?php $__errorArgs = ['vaccine_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Price -->
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label fw-semibold text-muted small text-uppercase">Log Overhead Price (KES)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted fw-medium border-end-0">KES</span>
                            <input type="number" name="price" id="price" 
                                   class="form-control border-start-0 <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   step="0.01" min="0" placeholder="0.00" value="<?php echo e(old('price')); ?>" required>
                        </div>
                        <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback d-block"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <div class="row">
                    <!-- Date Given -->
                    <div class="col-md-6 mb-3">
                        <label for="date_given" class="form-label fw-semibold text-muted small text-uppercase">Administration Date Given</label>
                        <input type="date" name="date_given" id="date_given" 
                               class="form-control <?php $__errorArgs = ['date_given'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               value="<?php echo e(old('date_given', date('Y-m-d'))); ?>" required>
                        <?php $__errorArgs = ['date_given'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Next Due -->
                    <div class="col-md-6 mb-3">
                        <label for="next_due" class="form-label fw-semibold text-muted small text-uppercase">Next Dynamic Booster Due (Optional)</label>
                        <input type="date" name="next_due" id="next_due" 
                               class="form-control <?php $__errorArgs = ['next_due'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               value="<?php echo e(old('next_due')); ?>">
                        <?php $__errorArgs = ['next_due'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                <!-- Notes Textbox Section -->
                <div class="mb-3">
                    <label for="notes" class="form-label fw-semibold text-muted small text-uppercase">Batch Condition Observations/Notes</label>
                    <textarea name="notes" id="notes" class="form-control" rows="3" 
                              placeholder="Write batch reactions, syringe sizing measurements, or instructions here..."><?php echo e(old('notes')); ?></textarea>
                </div>

                <!-- Document Image Field + Dynamic Frontend Script Preview Grid Element -->
                <div class="mb-4">
                    <label for="image" class="form-label fw-semibold text-muted small text-uppercase">Vial Label / Medicine Photo Attachment</label>
                    <input type="file" name="image" id="image" class="form-control <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" accept="image/*" onchange="previewUploadImage(this);">
                    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback d-block"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    
                    <!-- Dynamic client-side container block logic -->
                    <div id="live-upload-preview-box" class="mt-3 d-none">
                        <span class="d-block small text-muted mb-2 fw-medium">Selected image viewport preview:</span>
                        <img id="preview-viewport-element" src="#" alt="" class="img-thumbnail style-contain-img" style="max-height: 140px;">
                    </div>
                </div>

                <div class="pt-2 border-top d-flex gap-2">
                    <button type="submit" class="btn btn-success fw-bold px-4">Save Entry Record</button>
                    <a href="<?php echo e(route('admin.vaccinations.index')); ?>" class="btn btn-light border fw-medium px-4">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Pure JS logic mechanism block for image file rendering directly on-the-fly -->
<script>
function previewUploadImage(inputElement) {
    const visualBox = document.getElementById('live-upload-preview-box');
    const visualTarget = document.getElementById('preview-viewport-element');
    
    if (inputElement.files && inputElement.files[0]) {
        const fileReaderObject = new FileReader();
        fileReaderObject.onload = function(e) {
            visualTarget.src = e.target.result;
            visualBox.classList.remove('d-none');
        }
        fileReaderObject.readAsDataURL(inputElement.files[0]);
    } else {
        visualBox.classList.add('d-none');
    }
}
</script>

<style>
.style-contain-img { object-fit: contain; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\amic_farm\resources\views/admin/vaccinations/create.blade.php ENDPATH**/ ?>