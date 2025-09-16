@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h3>💬 Chatbot</h3>

    <div id="chat-box" 
         style="border:1px solid #ddd; padding:10px; height:400px; overflow-y:auto; margin-bottom:15px;">
    </div>

    <div class="d-flex">
        <input type="text" id="message" class="form-control me-2" placeholder="Nhập tin nhắn..." />
        <button class="btn btn-primary" onclick="sendMessage()">Gửi</button>
    </div>
</div>

<script>
async function sendMessage() {
    let msg = document.getElementById("message").value.trim();
    if (!msg) return;

    // Append tin nhắn user
    let chatBox = document.getElementById("chat-box");
    chatBox.innerHTML += `<p><b>Bạn:</b> ${msg}</p>`;

    // Gửi đến Laravel -> Node.js
    let res = await fetch("{{ url('/chat') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ message: msg })
    });

    let data = await res.json();

    // Hiển thị phản hồi chatbot
    chatBox.innerHTML += `<p><b>Bot:</b> ${data.reply ?? 'Lỗi rồi 😅'}</p>`;
    chatBox.scrollTop = chatBox.scrollHeight;

    // Reset input
    document.getElementById("message").value = "";
}
</script>
@endsection
