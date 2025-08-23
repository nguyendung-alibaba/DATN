{{-- Thành phần này nhận biến $status, là một đối tượng DonHang hoặc tương tự --}}
@php
    $statusText = $status->trang_thai ?? 'unknown'; // Mặc định nếu không có trạng thái
    $statusClass = ''; // Lớp CSS Bootstrap để hiển thị màu sắc

    // Ánh xạ trạng thái sang tiếng Việt
    $statusMapping = [
        'pending'           => 'Chờ xử lý',
        'confirmed'         => 'Đã xác nhận',
        'shipping'          => 'Đang giao hàng',
        'completed'         => 'Hoàn thành',
        'cancelled'         => 'Đã hủy',
        'failed'            => 'Giao hàng thất bại',
        'failed_returned'   => 'Thất bại & Đã về kho',
        'cho_xu_ly'         => 'Chờ xử lý hoàn trả',
        'dang_tra'          => 'Đang trả hàng',
        'da_hoan_tra'       => 'Đã hoàn trả',
        'tu_choi'           => 'Đã từ chối hoàn trả',
        'returned'          => 'Đã trả về kho',
        'refunded'          => 'Đã hoàn tiền',
        'unknown'           => 'Không xác định',
    ];

    // Xác định class CSS tương ứng với trạng thái
    switch ($statusText) {
        case 'pending':
            $statusClass = 'badge bg-warning text-dark';
            break;
        case 'confirmed':
            $statusClass = 'badge bg-info text-dark';
            break;
        case 'shipping':
            $statusClass = 'badge bg-primary';
            break;
        case 'completed':
            $statusClass = 'badge bg-success';
            break;
        case 'cancelled':
            $statusClass = 'badge bg-danger';
            break;
        case 'failed':
            $statusClass = 'badge bg-dark';
            break;
        case 'failed_returned':
            $statusClass = 'badge bg-secondary';
            break;
        case 'cho_xu_ly':
            $statusClass = 'badge bg-danger';
            break;
        case 'dang_tra':
            $statusClass = 'badge bg-info text-dark';
            break;
        case 'da_hoan_tra':
            $statusClass = 'badge bg-success';
            break;
        case 'returned':
            $statusClass = 'badge bg-secondary';
            break;
        case 'refunded':
            $statusClass = 'badge bg-secondary';
            break;
        case 'tu_choi':
            $statusClass = 'badge bg-danger';
        default:
            $statusClass = 'badge bg-light text-dark';
            break;
    }

    // Nếu có trạng thái hoàn trả chưa hoàn tất
    if (isset($hoanTra) && $hoanTra && $hoanTra->trang_thai != 'completed') {
        $statusMapping[$statusText] .= ' (Hoàn Trả)';
        $statusClass = 'badge bg-danger'; // Ghi đè màu đỏ cho hoàn trả
    }

    // Lấy nội dung hiển thị tiếng Việt
    $displayText = $statusMapping[$statusText] ?? 'Không xác định';
@endphp

<span class="{{ $statusClass }}">
    {{ $displayText }}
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