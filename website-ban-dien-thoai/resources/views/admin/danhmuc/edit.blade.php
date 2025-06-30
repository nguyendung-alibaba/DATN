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
    <h2 class="m-0">Chỉnh sửa danh mục</h2>
    <a href="{{ route('danhmuc.index') }}" class="btn btn-primary">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
</div>

<div class="content-card">
    <div class="content-card-body table-responsive">
        <table class="table table-bordered align-middle table-hover">
            <thead class="table-light text-center">
                <tr>
                    <th>ID</th>
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <form action="{{ route('danhmuc.update', $category->category_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <td class="text-center">{{ $category->category_id }}</td>
                        <td><input type="text" class="form-control" value="{{ $category->ten_danh_muc }}" name="ten_danh_muc"></td>
                        <td><input type="text" class="form-control" value="{{ $category->mo_ta }}" name="mo_ta"></td>
                        <td class="text-center">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bi bi-save"></i> Lưu
                            </button>
                        </td>
                    </form>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection