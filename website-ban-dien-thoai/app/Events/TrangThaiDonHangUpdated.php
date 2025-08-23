<?php

namespace App\Events;

use App\Models\DonHang; // Đảm bảo đã import DonHang model
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Support\Facades\View; // Import View Facade để render Blade components

class TrangThaiDonHangUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $donHang; // Truyền cả đối tượng DonHang vào constructor

    public function __construct(DonHang $donHang)
    {
        $this->donHang = $donHang;
    }

    /**
     * Trả về channel private dạng donhang.{id}
     */
    public function broadcastOn()
    {
        return new PrivateChannel('donhang.' . $this->donHang->id);
    }

    /**
     * Tên event phía client sẽ lắng nghe là: .TrangThaiDonHangUpdated
     */
    public function broadcastAs()
    {
        return 'TrangThaiDonHangUpdated';
    }

    /**
     * Dữ liệu truyền xuống client
     */
    public function broadcastWith()
    {
        // $statusToShow = $this->donHang->hoanTraHang?->trang_thai ?? $this->donHang->trang_thai;

        return [
            'donHangId' => $this->donHang->id,
            'newStatus' => $this->donHang->trang_thai,
            'newStatusText' => $this->getTrangThaiText($this->donHang->trang_thai),
            'newStatusHtml' => View::make('components.donhang-status', [
                'status' => $this->donHang->trang_thai,
                'hoanTra' => $this->donHang->hoanTraHang
            ])->render(),
            'thao_tac_html' => View::make('components.client-donhang-actions', [
                'donHang' => $this->donHang
            ])->render(),
        ];
    }

    /**
     * Hàm helper để lấy văn bản hiển thị trạng thái
     * Bạn có thể đặt logic này trong một helper hoặc enum nếu có
     */
    protected function getTrangThaiText(string $status): string
    {
        switch ($status) {
            case 'pending':
                return 'Chờ xử lý';
            case 'confirmed':
                return 'Đã xác nhận';
            case 'shipping':
                return 'Đang giao hàng';
            case 'completed':
                return 'Hoàn thành';
            case 'cancelled':
                return 'Đã hủy';
            case 'failed':
                return 'Giao hàng thất bại';
            case 'returned':
                return 'Đã trả về kho';
            case 'refunded':
                return 'Đã hoàn tiền';
            case 'cho_xu_ly':
                return 'Chờ xử lý hoàn trả';
            case 'dang_tra':
                return 'Đang trả hàng';
            case 'da_hoan_tra':
                return 'Đã hoàn trả';
            case 'tu_choi':
                return 'Đã từ chối hoàn trả';
            case 'failed_returned':
                return 'Thất bại & Đã về kho';
            default:
                return 'Không rõ';
        }
    }
}
