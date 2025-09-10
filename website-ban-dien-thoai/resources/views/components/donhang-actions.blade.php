@props(['donHang']) {{-- Truyền toàn bộ đối tượng DonHang vào --}}

<div class="btn-group" role="group">
    <a href="{{ route('don-hang.show', $donHang->id) }}" class="btn btn-sm btn-info">Chi tiết</a>

    @if ($donHang->trang_thai === 'pending')
    <form action="{{ route('donhang.confirm', $donHang->id) }}" method="POST" style="display:inline;" class="action-form">
        @csrf
        <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Xác nhận đơn hàng này?')">Xác nhận</button>
    </form>
    @endif

    @if ($donHang->trang_thai === 'confirmed')
    <form action="{{ route('donhang.giaohang', $donHang->id) }}" method="POST" style="display:inline;" class="action-form">
        @csrf
        <button type="submit" class="btn btn-sm btn-warning" onclick="return confirm('Chuyển sang giao hàng?')">Giao hàng</button>
    </form>
    @endif

    @if ($donHang->trang_thai === 'shipping')
    <form action="{{ route('donhang.trahang', $donHang->id) }}" method="POST" style="display:inline;" class="action-form">
        @csrf
        <button type="submit" class="btn btn-sm btn-secondary" onclick="return confirm('Xử lý giao hàng thất bại?')">Giao thất bại</button>
    </form>
    @endif

    @if ($donHang->trang_thai === 'failed')
    <form action="{{ route('donhang.nhanve', $donHang->id) }}" method="POST" style="display:inline;" class="action-form">
        @csrf
        <button type="submit" class="btn btn-sm btn-dark" onclick="return confirm('Xác nhận nhận hàng về kho?')">Nhận về kho</button>
    </form>
    @endif

    @if (in_array($donHang->trang_thai, ['pending', 'confirmed', 'failed']))
    <form action="{{ route('donhang.huy', $donHang->id) }}" method="POST" style="display:inline;" class="action-form">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hủy đơn hàng này?')">Hủy đơn</button>
    </form>
    @endif

    @if ($donHang->hoanTra && $donHang->hoanTra->trang_thai === 'cho_xu_ly' && !$donHang->hoanTra->ly_do_tu_choi)
        <button class="btn btn-sm btn-success btn-mo-modal-hoan-tien"
            data-bs-toggle="modal"
            data-bs-target="#modalHoanTien"
            data-id="{{ $donHang->id }}"
            data-ma="{{ $donHang->ma_don_hang }}"
            data-phuongthuc="{{ $donHang->hoanTra->phuong_thuc_hoan }}">
            ✔ Hoàn tiền
        </button>

        <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalTuChoi_{{ $donHang->id }}">
            ✖ Từ chối
        </button>
    @else
        @if ($donHang->hoanTra && $donHang->hoanTra->ly_do_tu_choi)
            <span class="badge bg-danger d-block mt-1">Đã từ chối hoàn tiền</span>
            {{-- <small class="text-muted">{{ Str::limit($donHang->hoanTra->ly_do_tu_choi, 500) }}</small> --}}
        @endif
    @endif

    @if (in_array($donHang->trang_thai, ['failed', 'returned', 'failed_returned']))
    <form action="{{ route('don-hang.destroy', $donHang->id) }}" method="POST" style="display:inline;" class="action-form">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Xóa đơn hàng này?')">Xóa đơn</button>
    </form>
    @endif
</div>