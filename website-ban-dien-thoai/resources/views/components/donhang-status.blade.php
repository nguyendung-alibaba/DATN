@props(['status', 'hoanTra' => null, 'soLanGiaoThatBai' => 0])

@php
    use Illuminate\Support\Str;

    $badgeClass = 'secondary';
    $statusText = 'Không rõ';

    switch ($status) {
        case 'pending': $badgeClass = 'warning'; $statusText = 'Chờ xử lý'; break;
        case 'confirmed': $badgeClass = 'info'; $statusText = 'Đã xác nhận'; break;
        case 'shipping': $badgeClass = 'primary'; $statusText = 'Đang giao hàng'; break;
        case 'completed': $badgeClass = 'success'; $statusText = 'Hoàn thành'; break;
        case 'cancelled': $badgeClass = 'danger'; $statusText = 'Đã hủy'; break;
        case 'failed': $badgeClass = 'dark'; $statusText = 'Giao thất bại'; break;
        case 'returned': $badgeClass = 'secondary'; $statusText = 'Đã trả về kho'; break;
        case 'refunded': $badgeClass = 'secondary'; $statusText = 'Đã hoàn tiền'; break;
        case 'cho_xu_ly': $badgeClass = 'danger'; $statusText = 'Chờ xử lý'; break;
        case 'dang_tra': $badgeClass = 'info text-dark'; $statusText = 'Đang trả hàng'; break;
        case 'da_hoan_tra': $badgeClass = 'success'; $statusText = 'Đã hoàn trả'; break;
        case 'tu_choi': $badgeClass = 'danger'; $statusText = 'Đã từ chối hoàn trả'; break;
        case 'failed_returned': $badgeClass = 'secondary'; $statusText = 'Thất bại & Đã về kho'; break;
    }
@endphp

<span class="badge bg-{{ $badgeClass }}">
    {{ $statusText }}
</span>

@if ($hoanTra)
    @php
        $htBadgeClass = match($hoanTra->trang_thai) {
            'cho_xu_ly', 'pending' => 'warning',
            'dang_tra' => 'info text-dark',
            'da_hoan_tra' => 'success',
            'tu_choi' => 'danger',
            default => 'secondary'
        };
    @endphp
    <span class="badge bg-{{ $htBadgeClass }} d-block mt-1">
        Hoàn trả: {{ Str::title(str_replace('_', ' ', $hoanTra->trang_thai)) }}
    </span>
    @if ($hoanTra->ly_do_tu_choi)
        <small class="text-muted d-block">
            Lý do từ chối: {{ Str::limit($hoanTra->ly_do_tu_choi, 150) }}
        </small>
    @endif
@endif

@if ($soLanGiaoThatBai > 0)
    <small class="text-muted d-block">
        Giao thất bại: {{ $soLanGiaoThatBai }} lần
    </small>
@endif