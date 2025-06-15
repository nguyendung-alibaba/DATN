<?php $__env->startSection('title', 'Danh sách sản phẩm'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Danh sách sản phẩm</h2>
    <a href="<?php echo e(route('sanpham.create')); ?>" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Thêm sản phẩm
    </a>
</div>

<div class="content-card">
    <div class="content-card-body table-responsive">
        <table class="table table-bordered align-middle table-hover">
            <thead class="table-light text-center">
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Danh mục</th>
                    <th>Thương hiệu</th>
                    <th>Ảnh</th>
                    <th>Giá gốc</th>
                    <th>Giá bán</th>
                    <th>Tồn kho</th>
                    <th>Biến thể</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $sanphams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="text-center"><?php echo e($sp->product_id); ?></td>
                    <td><?php echo e($sp->ten_san_pham); ?></td>
                    <td><?php echo e($sp->danhMuc->ten_danh_muc ?? '-'); ?></td>
                    <td><?php echo e($sp->thuongHieu->ten_thuong_hieu ?? '-'); ?></td>
                    <td class="text-center">
                        <?php if($sp->image): ?>
                            <img src="<?php echo e(asset('storage/' . $sp->image)); ?>" alt="Ảnh" style="width: 70px; height: auto;">
                        <?php else: ?>
                            <small>Không có ảnh</small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e(number_format($sp->gia_goc)); ?>₫</td>
                    <td><?php echo e(number_format($sp->gia_ban)); ?>₫</td>
                    <td class="text-center"><?php echo e($sp->so_luong_ton); ?></td>
                    <td>
                        <div style="max-height: 120px; overflow-y: auto;">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-secondary text-center">
                                    <tr>
                                        <th>Màu</th>
                                        <th>Size</th>
                                        <th>Giá</th>
                                        <th>SL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $sp->variants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($v->color->name ?? ''); ?></td>
                                        <td><?php echo e($v->size->name ?? ''); ?></td>
                                        <td><?php echo e(number_format($v->price)); ?>₫</td>
                                        <td><?php echo e($v->quantity); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    </td>
                    <td class="text-center">
                        <a href="<?php echo e(route('sanpham.show', $sp->product_id)); ?>" class="btn btn-info btn-sm mb-1">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="<?php echo e(route('sanpham.edit', $sp->product_id)); ?>" class="btn btn-warning btn-sm mb-1">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form action="<?php echo e(route('sanpham.destroy', $sp->product_id)); ?>" method="POST" style="display:inline-block;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\DATN-admin\website-ban-dien-thoai\resources\views/admin/sanpham/index.blade.php ENDPATH**/ ?>