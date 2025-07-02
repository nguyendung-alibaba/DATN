@extends('admin.layouts.admin')

@section('title', 'Danh sách đơn hàng')

@section('css')
<style>
/* Custom Delete Popup Styles */
.delete-popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 10000;
    display: none;
    justify-content: center;
    align-items: center;
    animation: fadeIn 0.3s ease;
}

.delete-popup-overlay.show {
    display: flex;
}

.delete-popup {
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    max-width: 450px;
    width: 90%;
    max-height: 90vh;
    overflow: hidden;
    animation: slideIn 0.3s ease;
}

.delete-popup-header {
    padding: 1.5rem;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.delete-popup-header i {
    font-size: 1.5rem;
}

.delete-popup-header h4 {
    margin: 0;
    color: #1e293b;
    font-weight: 600;
}

.delete-popup-body {
    padding: 1.5rem;
}

.warning-message {
    background: #fef3cd;
    border: 1px solid #fecba1;
    color: #856404;
    padding: 0.75rem;
    border-radius: 6px;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.delete-popup-body p {
    margin-bottom: 1rem;
    color: #374151;
}

.order-info {
    background: #f8fafc;
    padding: 1rem;
    border-radius: 8px;
    border-left: 4px solid #6366f1;
}

.order-info p {
    margin-bottom: 0.5rem;
}

.order-info p:last-child {
    margin-bottom: 0;
}

.delete-popup-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
}

.btn-cancel, .btn-delete {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.2s ease;
}

.btn-cancel {
    background: #6b7280;
    color: white;
}

.btn-cancel:hover {
    background: #4b5563;
}

.btn-delete {
    background: #dc2626;
    color: white;
}

.btn-delete:hover {
    background: #b91c1c;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideIn {
    from { 
        opacity: 0;
        transform: translateY(-20px) scale(0.95);
    }
    to { 
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="m-0">Danh sách đơn hàng</h2>
    {{-- <a href="{{ route('sanpham.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Thêm sản phẩm
    </a> --}}
</div>

<div class="content-card">
    <div class="content-card-body table-responsive">
        <table class="table table-bordered align-middle table-hover">
            <thead class="table-light text-center">
                <tr>
                    <th>ID</th>
                    <th>Mã đơn hàng</th>
                    <th>Người đặt</th>
                    <th>Người nhận</th>
                    <th>Ngày đặt</th>
                    <th>Trạng thái</th>
                    <th>Tổng tiền</th>
                    <th>Phương thức thanh toán</th>
                    <th>Ghi chú</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td class="text-center">{{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}</td>
                    <td>{{ $order->ma_don_hang }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->ten_nguoi_nhan }}</td>
                    <td>{{ $order->ngay_dat }}</td>
                    <td>
                        <span class="badge bg-{{ $order->trang_thai == 'pending' ? 'warning' : 
                            ($order->trang_thai == 'confirmed' ? 'info' : 
                            ($order->trang_thai == 'processing' ? 'primary' : 
                            ($order->trang_thai == 'shipping' ? 'secondary' : 
                            ($order->trang_thai == 'delivered' ? 'success' : 
                            ($order->trang_thai == 'completed' ? 'success' : 
                            ($order->trang_thai == 'cancelled' ? 'danger' : 
                            ($order->trang_thai == 'failed' ? 'danger' : 'secondary'))))))) }}">
                            {{ $order->trang_thai_text }}
                        </span>
                    </td>
                    <td>{{ number_format($order->tong_tien) }} VNĐ</td>
                    <td>{{ $order->phuong_thuc_thanh_toan }}</td>
                    <td>{{ $order->ghi_chu }}</td>
                    <td class="text-center">
                        <a href="{{ route('donhang.show', $order->id) }}" class="btn btn-info btn-sm me-1" title="Xem chi tiết">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('donhang.edit', $order->id) }}" class="btn btn-warning btn-sm me-1" title="Chỉnh sửa">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" title="Xóa" 
                                onclick="confirmDelete('{{ $order->id }}', '{{ $order->ma_don_hang }}', '{{ $order->ten_nguoi_nhan }}')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>           
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Custom Delete Popup -->
<div id="deletePopup" class="delete-popup-overlay">
    <div class="delete-popup">
        <div class="delete-popup-header">
            <i class="bi bi-exclamation-triangle text-danger"></i>
            <h4>Xác nhận xóa đơn hàng</h4>
        </div>
        <div class="delete-popup-body">
            <div class="warning-message">
                <i class="bi bi-info-circle"></i>
                <strong>Cảnh báo:</strong> Hành động này không thể hoàn tác!
            </div>
            <p>Bạn có chắc chắn muốn xóa đơn hàng này?</p>
            <div class="order-info">
                <p><strong>Mã đơn hàng:</strong> <span id="popup-order-code"></span></p>
                <p><strong>Khách hàng:</strong> <span id="popup-customer-name"></span></p>
            </div>
        </div>
        <div class="delete-popup-footer">
            <button type="button" class="btn-cancel" onclick="closeDeletePopup()">
                <i class="bi bi-x-circle"></i> Hủy
            </button>
            <button type="button" class="btn-delete" onclick="executeDelete()">
                <i class="bi bi-trash"></i> Xác nhận xóa
            </button>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
let currentOrderId = null;

function confirmDelete(orderId, orderCode, customerName) {
    currentOrderId = orderId;
    
    // Update popup content
    document.getElementById('popup-order-code').textContent = orderCode;
    document.getElementById('popup-customer-name').textContent = customerName;
    
    // Show popup
    const popup = document.getElementById('deletePopup');
    popup.classList.add('show');
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
}

function closeDeletePopup() {
    const popup = document.getElementById('deletePopup');
    popup.classList.remove('show');
    
    // Restore body scroll
    document.body.style.overflow = '';
    
    // Clear current order id
    currentOrderId = null;
}

function executeDelete() {
    if (!currentOrderId) {
        console.error('No order ID to delete');
        return;
    }
    
    // Create and submit form
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("donhang.destroy", ":id") }}'.replace(':id', currentOrderId);
    
    // Add CSRF token
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    form.appendChild(csrfToken);
    
    // Add method field
    const methodField = document.createElement('input');
    methodField.type = 'hidden';
    methodField.name = '_method';
    methodField.value = 'DELETE';
    form.appendChild(methodField);
    
    // Add to body and submit
    document.body.appendChild(form);
    form.submit();
}

// Close popup when clicking outside
document.getElementById('deletePopup').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeletePopup();
    }
});

// Close popup with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDeletePopup();
    }
});
</script>
@endsection