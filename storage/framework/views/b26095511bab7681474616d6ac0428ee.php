<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Order Information Summary</h2>
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-outline-secondary btn-sm">
            ← Back to Orders List
        </a>
    </div>

    <div class="row g-4">
        <!-- Main Order Summary Info Card -->
        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-3 p-4 mb-4">
                <h4 class="mb-3 border-bottom pb-2 text-muted fw-bold">Order Details</h4>
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Order ID:</div>
                    <div class="col-sm-8 fw-bold">#<?php echo e($order->id); ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Order Placed:</div>
                    <div class="col-sm-8"><?php echo e($order->created_at->format('M d, Y \a\t h:i A')); ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Fulfillment Status:</div>
                    <div class="col-sm-8">
                        <?php if($order->status == 'pending'): ?>
                            <span class="badge bg-warning text-dark px-2.5 py-1.5">Waiting for Checkout PIN</span>
                        <?php elseif($order->status == 'completed'): ?>
                            <span class="badge bg-success px-2.5 py-1.5">Awaiting Processing (Paid)</span>
                        <?php elseif($order->status == 'delivered'): ?>
                            <span class="badge bg-primary px-2.5 py-1.5">Handed over / Dispatched</span>
                        <?php else: ?>
                            <span class="badge bg-danger px-2.5 py-1.5">Transaction Aborted</span>
                        <?php endif; ?>
                    </div>
                </div>

                <h4 class="mt-4 mb-3 border-bottom pb-2 text-muted fw-bold">Product Summary</h4>
                <?php if($order->product): ?>
                    <div class="d-flex align-items-center bg-light p-3 rounded-3">
                        <?php if($order->product->image): ?>
                            <img src="<?php echo e(asset('storage/' . $order->product->image)); ?>" 
                                 width="70" height="70" class="rounded border me-3 object-fit-cover">
                        <?php endif; ?>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold"><?php echo e(ucfirst(str_replace('_',' ',$order->product->name))); ?></h6>
                            <small class="text-muted d-block">Unit Cost: KES <?php echo e(number_format($order->product->price, 2)); ?></small>
                            <small class="text-muted">Quantity: <?php echo e($order->quantity ?? 1); ?> items</small>
                        </div>
                        <div class="text-end fw-bold text-success fs-5">
                            KES <?php echo e(number_format($order->total_amount, 2)); ?>

                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">Linked inventory product details record missing.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- M-Pesa & Customer Details Column -->
        <div class="col-md-5">
            <!-- Customer Summary card -->
            <div class="card border-0 shadow-sm rounded-3 p-4 mb-4">
                <h4 class="mb-3 border-bottom pb-2 text-muted fw-bold">Customer Profiles</h4>
                <p class="mb-1"><strong>Name:</strong> <?php echo e($order->customer_name); ?></p>
                <p class="mb-0"><strong>Phone:</strong> <code class="fs-6 text-dark fw-bold"><?php echo e($order->phone); ?></code></p>
            </div>

            <!-- Transaction Metadata Card -->
            <?php if($order->checkout_request_id || $order->mpesa_receipt_number): ?>
                <div class="card border-0 shadow-sm rounded-3 p-4 bg-white border-start border-4 <?php echo e($order->status === 'failed' ? 'border-danger' : 'border-success'); ?>">
                    <h4 class="mb-3 text-muted fw-bold">M-Pesa Gateway Tracking</h4>
                    
                    <?php if($order->mpesa_receipt_number): ?>
                        <div class="mb-3">
                            <label class="small text-muted d-block">Safaricom Receipt Code</label>
                            <span class="fs-4 fw-bold text-dark tracking-wide"><?php echo e($order->mpesa_receipt_number); ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="mb-0">
                        <label class="small text-muted d-block">Daraja API Checkout Reference</label>
                        <small class="font-monospace text-wrap d-block bg-light p-2 rounded text-secondary"><?php echo e($order->checkout_request_id ?? 'N/A'); ?></small>
                    </div>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm rounded-3 p-4 bg-light text-center text-muted">
                    No active M-Pesa tracking keys registered for this entry.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\amic_farm\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>