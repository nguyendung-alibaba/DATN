<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h2 class="mb-4 fw-bold">📦 Chi tiết sản phẩm</h2>

    <div class="card shadow border-0 mb-4">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <ul class="list-unstyled">
                        <li><strong>ID:</strong> <?php echo $sanpham->product_id; ?></li>
                        <li><strong>Tên sản phẩm:</strong> <?php echo $sanpham->ten_san_pham; ?></li>
                        <li><strong>Danh mục:</strong> <?php echo $sanpham->danhMuc->ten_danh_muc ?? '-'; ?></li>
                        <li><strong>Thương hiệu:</strong> <?php echo $sanpham->thuongHieu->ten_thuong_hieu ?? '-'; ?></li>
                        <li><strong>Giá gốc:</strong> <?php echo number_format($sanpham->gia_goc); ?>đ</li>
                        <li><strong>Giá bán:</strong> <span class="text-danger fw-semibold"><?php echo number_format($sanpham->gia_ban); ?>đ</span></li>
                        <li><strong>Tồn kho:</strong> <?php echo $sanpham->so_luong_ton; ?></li>
                        <li><strong>Nổi bật:</strong> <?php echo $sanpham->is_featured ? '<span class="badge bg-success">Có</span>' : '<span class="badge bg-secondary">Không</span>'; ?></li>
                        <li><strong>Bán chạy:</strong> <?php echo $sanpham->is_bestseller ? '<span class="badge bg-warning text-dark">Có</span>' : '<span class="badge bg-secondary">Không</span>'; ?></li>
                        <li><strong>Trạng thái:</strong> <?php echo $sanpham->trang_thai ? '<span class="badge bg-primary">Hiển thị</span>' : '<span class="badge bg-dark">Ẩn</span>'; ?></li>
                    </ul>
                </div>

                <div class="col-md-6 text-center">
                    <?php if($sanpham->image): ?>
                        <img src="<?php echo asset('storage/' . $sanpham->image); ?>" class="img-fluid rounded border" style="max-height: 280px;" alt="Ảnh sản phẩm">
                    <?php else: ?>
                        <div class="text-muted fst-italic">Không có ảnh sản phẩm</div>
                    <?php endif; ?>
                </div>
            </div>

            <hr class="my-4">

            <div>
                <h5 class="fw-semibold">📝 Mô tả ngắn</h5>
                <div class="bg-light rounded p-2 mb-3"><?php echo $sanpham->mo_ta_ngan; ?></div>

                <h5 class="fw-semibold">📃 Mô tả chi tiết</h5>
                <div class="bg-light rounded p-2"><?php echo $sanpham->mo_ta_chi_tiet; ?></div>
            </div>
        </div>
    </div>

    <div class="card shadow border-0">
        <div class="card-header bg-white">
            <h5 class="mb-0">🎨 Các biến thể sản phẩm</h5>
        </div>
        <div class="card-body">
            <?php if($sanpham->variants && count($sanpham->variants)): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>Màu</th>
                                <th>Kích cỡ</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($sanpham->variants as $v): ?>
                                <tr>
                                    <td><?php echo $v->color->name ?? '-'; ?></td>
                                    <td><?php echo $v->size->name ?? '-'; ?></td>
                                    <td><?php echo number_format($v->price); ?>đ</td>
                                    <td><?php echo $v->quantity; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">Chưa có biến thể nào cho sản phẩm này.</div>
            <?php endif; ?>
        </div>
    </div>

    <a href="<?php echo route('sanpham.index'); ?>" class="btn btn-outline-secondary mt-4">
        ← Quay lại danh sách sản phẩm
    </a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\DATN-admin\website-ban-dien-thoai\resources\views/admin/sanpham/show.blade.php ENDPATH**/ ?>