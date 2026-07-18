<?php $__env->startSection('content'); ?>
<div class="container py-2">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 class="mb-1 fw-bold text-dark">Vaccination Records</h1>
            <p class="text-muted mb-0">Track and manage all batch vaccination schedules</p>
        </div>
        <a href="<?php echo e(route('admin.vaccinations.create')); ?>" class="btn btn-primary fw-medium rounded-pill px-3 shadow-sm">
            ➕ Add New Record
        </a>
    </div>

    <!-- Main Table Card Layout -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="table-responsive">
            <table class="table align-middle mb-0 table-hover">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3 py-3">ID</th>
                        <th>Target Stock Item</th>
                        <th>Vaccine Label</th>
                        <th>Administration Date</th>
                        <th>Next Due Deadline</th>
                        <th>Visual Proof</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $vaccinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-3 text-muted fw-semibold">#<?php echo e($vac->id); ?></td>
                        <td class="fw-medium text-dark">
                            <?php echo e($vac->product ? Str::title(str_replace('_', ' ', $vac->product->name)) : 'N/A'); ?>

                        </td>
                        <td><span class="badge bg-info-subtle text-info border px-2 py-1 rounded fw-semibold text-uppercase fs-mini"><?php echo e($vac->vaccine_name); ?></span></td>
                        <td class="text-secondary fw-medium">
                            <?php echo e(is_string($vac->date_given) ? date('Y-m-d', strtotime($vac->date_given)) : $vac->date_given->format('Y-m-d')); ?>

                        </td>
                        <td>
                            <?php if($vac->next_due): ?>
                                <span class="text-danger fw-semibold">
                                    <?php echo e(is_string($vac->next_due) ? date('Y-m-d', strtotime($vac->next_due)) : $vac->next_due->format('Y-m-d')); ?>

                                </span>
                            <?php else: ?>
                                <span class="text-muted small">One-time batch</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($vac->image): ?>
                                <!-- ✅ FIXED BUCKET URL PATH: Added missing 'vaccinations/' subfolder segment -->
                                <img src="<?php echo e(asset('storage/vaccinations/' . $vac->image)); ?>" 
                                     width="44" height="44" class="rounded border style-cover shadow-sm" 
                                     alt="Vaccine Batch Record">
                            <?php else: ?>
                                <div class="bg-light rounded border text-muted d-flex align-items-center justify-content-center text-center" style="width: 44px; height: 44px; font-size: 11px;">
                                    🧪
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-3">
                            <form action="<?php echo e(route('admin.vaccinations.destroy', $vac->id)); ?>" method="POST" class="d-inline-block">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3" 
                                        onclick="return confirm('Are you sure you want to delete this log entry? This operation cannot be undone.')">
                                    Remove
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            🔬 No vaccination tracking items found in the logging history database.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.style-cover { object-fit: cover; }
.fs-mini { font-size: 11px; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\amic_farm\resources\views/admin/vaccinations/index.blade.php ENDPATH**/ ?>