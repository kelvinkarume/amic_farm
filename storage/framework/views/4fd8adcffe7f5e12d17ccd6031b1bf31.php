

<?php $__env->startSection('content'); ?>
<div class="container">
    <h1>Vaccinations</h1>
    <p class="lead">Track all vaccination schedules</p>

    <a href="<?php echo e(route('admin.vaccinations.create')); ?>" class="btn btn-primary mb-3">Add Vaccination</a>

    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Chick/Chicken Name</th>
                <th>Vaccine</th>
                <th>Date Given</th>
                <th>Next Due</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $vaccinations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($vac->id); ?></td>
                    <td><?php echo e($vac->product->name ?? 'N/A'); ?></td>
                    <td><?php echo e($vac->vaccine_name); ?></td>
                    <td><?php echo e($vac->date_given->format('Y-m-d')); ?></td>
                    <td><?php echo e($vac->next_due ? $vac->next_due->format('Y-m-d') : '-'); ?></td>
                    <td>
                        <?php if($vac->image): ?>
                            <img src="<?php echo e(asset('storage/vaccinations/'.$vac->image)); ?>" width="60" height="60" class="rounded" alt="Vaccine Image">
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td>
                        <form action="<?php echo e(route('admin.vaccinations.destroy', $vac->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-center">No vaccinations found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\amic-farm\resources\views/admin/vaccinations/index.blade.php ENDPATH**/ ?>