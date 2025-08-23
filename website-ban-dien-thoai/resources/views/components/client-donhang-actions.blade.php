@php
    $status = $donHang->trang_thai;
    $orderId = $donHang->id;
    $maDh = $donHang->ma_don_hang;
@endphp

<div class="d-flex flex-column gap-2">
    @switch($status)
        @case('pending')
            {{-- Hủy đơn --}}
            <form action="{{ route('donhang.huy', $orderId) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">Hủy đơn</button>
            </form>
            {{-- Chi tiết --}}
            <form action="{{ route('client.donhang.show', $orderId) }}" method="GET">
                <button type="submit" class="btn btn-sm btn-outline-info">Chi tiết</button>
            </form>
            @break

        @case('processing')
            <form action="{{ route('client.donhang.show', $orderId) }}" method="GET">
                <button type="submit" class="btn btn-sm btn-outline-info">Chi tiết</button>
            </form>
            @break

        @case('shipping')
            <form action="{{ route('client.donhang.show', $orderId) }}" method="GET">
                <button type="submit" class="btn btn-sm btn-outline-info">Chi tiết</button>
            </form>
            <form action="{{ route('client.donhang.hoanThanh', $orderId) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-success">Đã nhận hàng</button>
            </form>
            @break

        @case('completed')
            <form action="{{ route('client.donhang.show', $orderId) }}" method="GET">
                <button type="submit" class="btn btn-sm btn-outline-info">Chi tiết</button>
            </form>
            @if (!$donHang->hoanTra)
            <form action="{{ route('donhang.khieunai', $orderId) }}" method="GET">
                <button type="submit" class="btn btn-sm btn-outline-warning">Khiếu Nại, Hoàn Hàng</button>
            </form>
                
            @endif
            @break

        @case('cancelled')
        @case('returned')
        @case('failed')
            <form action="{{ route('client.donhang.show', $orderId) }}" method="GET">
                <button type="submit" class="btn btn-sm btn-outline-secondary">Chi tiết</button>
            </form>
            @break

        @case('complaint')
            <form action="{{ route('client.donhang.show', $orderId) }}" method="GET">
                <button type="submit" class="btn btn-sm btn-outline-info">Chi tiết</button>
            </form>
            @break

        @default
            <form action="{{ route('client.donhang.show', $orderId) }}" method="GET">
                <button type="submit" class="btn btn-sm btn-outline-secondary">Chi tiết</button>
            </form>
            @break
    @endswitch

    {{-- Hiển thị lý do từ chối hoàn trả --}}
    @if (isset($donHang->hoanTra) && $donHang->hoanTra && $donHang->hoanTra->trang_thai === 'tu_choi')
        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
            data-bs-target="#modalTuChoi{{ $donHang->id }}">
            <i class="fas fa-info-circle me-1"></i>
            Xem lý do
        </button>
    @endif
</div>
