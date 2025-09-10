<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChatBotController extends Controller
{
    public function handle(Request $request)
    {
        $userMessage = $request->input('message');
        
        // Phản hồi đơn giản
        $response = match (strtolower($userMessage)) {
            'hello', 'hi' => 'Xin chào! Tôi có thể giúp gì cho bạn?',
            'giá', 'price' => 'Bạn đang muốn hỏi giá của sản phẩm nào?',
            default => 'Tôi chưa hiểu ý bạn, bạn có thể nói lại không?',
        };

        return response()->json(['reply' => $response]);
    }
}
