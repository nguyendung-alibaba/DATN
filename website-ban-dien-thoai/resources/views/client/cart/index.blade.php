<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2 class="mb-4">🛒 Giỏ hàng của bạn</h2>

    <!-- <?php if($message = session()->pull('success')): ?>
        <div class="alert alert-success"><?php echo e($message); ?></div>
    <?php endif; ?> -->

    <?php if($items->isEmpty()): ?>
        <div class="alert alert-info">Bạn chưa có sản phẩm nào trong giỏ hàng.</div>
    <?php else: ?>
        <form method="POST" action="<?php echo e(route('cart.clear')); ?>">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger mb-3">🗑 Xóa toàn bộ giỏ hàng</button>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>#</th>
                        <th>Sản phẩm</th>
                        <th>Biến thể</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="text-center"><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($item->product->ten_san_pham ?? '[SP đã xóa]'); ?></td>
                        <td>
                            <?php if($item->variant): ?>
                                Màu: <?php echo e($item->variant->color->ten_mau ?? ''); ?>,
                                Size: <?php echo e($item->variant->size->ten_size ?? ''); ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="text-end"><?php echo e(number_format($item->don_gia, 0, ',', '.')); ?> đ</td>
                        <td class="text-center">
                            <form method="POST" action="<?php echo e(route('cart.update', $item->cart_item_id)); ?>" class="d-inline-block">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PUT'); ?>
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <input type="number" name="so_luong" value="<?php echo e($item->so_luong); ?>" min="1" class="form-control text-center" style="width: 80px;">
                                    <button class="btn btn-sm btn-primary">Cập nhật</button>
                                </div>
</form>
                        </td>
                        <td class="text-end"><?php echo e(number_format($item->don_gia * $item->so_luong, 0, ',', '.')); ?> đ</td>
                        <td class="text-center">
                            <form method="POST" action="<?php echo e(route('cart.destroy', $item->cart_item_id)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">Xóa</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <tr class="fw-bold bg-light">
                        <td colspan="5" class="text-end">Tổng tiền:</td>
                        <td colspan="2" class="text-end"><?php echo e(number_format($tong_tien, 0, ',', '.')); ?> đ</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <a href="<?php echo e(route('checkout.index')); ?>" class="btn btn-success float-end">🧾 Tiến hành thanh toán</a>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('client.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>