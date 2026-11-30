<?php $__env->startSection('content'); ?>
<div class="container py-2">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="mb-1 fw-bold text-dark">Vaccination Records</h1>
            <p class="text-muted mb-0">Track and manage all batch vaccination schedules</p>
        </div>

        <a href="<?php echo e(route('admin.vaccinations.create')); ?>"
           class="btn btn-primary rounded-pill px-3 shadow-sm">
            Add New Record
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">ID</th>
                        <th>Target Stock Item</th>
                        <th>Vaccine Label</th>
                        <th>Date Given</th>
                        <th>Next Due</th>
                        <th>Visual Proof</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php $__empty_1 = true; $__currentLoopData = $vaccinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                    <tr>

                        <td class="ps-3 fw-semibold text-muted">
                            #<?php echo e($vac->id); ?>

                        </td>

                        <td>
                            <?php echo e($vac->product ? \Illuminate\Support\Str::title(str_replace('_',' ',$vac->product->name)) : 'N/A'); ?>

                        </td>

                        <td>
                            <span class="badge bg-info text-dark">
                                <?php echo e($vac->vaccine_name); ?>

                            </span>
                        </td>

                        <td>
                            <?php echo e(is_string($vac->date_given) ? date('Y-m-d', strtotime($vac->date_given)) : $vac->date_given->format('Y-m-d')); ?>

                        </td>

                        <td>

                            <?php if($vac->next_due): ?>

                                <span class="text-danger fw-semibold">
                                    <?php echo e(is_string($vac->next_due) ? date('Y-m-d', strtotime($vac->next_due)) : $vac->next_due->format('Y-m-d')); ?>

                                </span>

                            <?php else: ?>

                                <span class="text-muted">
                                    One-time batch
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if(!empty($vac->image)): ?>

                                <?php
                                    // Resolves path gracefully whether DB holds 'filename.jpg', 'images/filename.jpg', or 'vaccinations/filename.jpg'
                                    if (\Illuminate\Support\Str::startsWith($vac->image, ['vaccinations/', 'images/'])) {
                                        $finalPath = $vac->image;
                                    } else {
                                        $finalPath = 'vaccinations/' . $vac->image;
                                    }
                                ?>

                                <img loading="lazy" decoding="async" src="<?php echo e(Storage::disk('public')->url($finalPath)); ?>"
                                     alt="Vaccination"
                                     width="50"
                                     height="50"
                                     class="rounded border shadow-sm style-cover">

                            <?php else: ?>

                                <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                                     style="width:50px;height:50px;">
                                    🧪
                                </div>

                            <?php endif; ?>

                        </td>

                        <td class="text-end pe-3">

                            <form action="<?php echo e(route('admin.vaccinations.destroy',$vac->id)); ?>"
                                  method="POST"
                                  class="d-inline">

                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>

                                <button
                                    class="btn btn-outline-danger btn-sm rounded-pill"
                                    onclick="return confirm('Delete this vaccination record?')">
                                    Remove
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            🔬 No vaccination records found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>
        </div>
    </div>
</div>

<style>
.style-cover{
    object-fit:cover;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\amic_farm\resources\views/admin/vaccinations/index.blade.php ENDPATH**/ ?>