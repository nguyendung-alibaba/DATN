<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\NewChatMessage;

class ChatController extends Controller
{
    public function send(Request $request)
    {
        $message = $request->input('message');

        // phát event realtime
        broadcast(new NewChatMessage($message))->toOthers();

        return response()->json(['status' => 'ok', 'message' => $message]);
    }
}
