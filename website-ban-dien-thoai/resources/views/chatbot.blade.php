@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Chatbot Realtime</h4>
    <div id="chat-box" style="height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 10px;"></div>
    <form id="chat-form">
        <input type="text" id="chat-input" class="form-control" placeholder="Nhập tin nhắn...">
        <button class="btn btn-primary mt-2">Gửi</button>
    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/app.js') }}"></script>
<script>
    // Gửi tin nhắn
    document.getElementById('chat-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const input = document.getElementById('chat-input');
        const message = input.value;
        if (message.trim() === '') return;
        fetch('/chat/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message })
        });
        input.value = '';
    });

    // Lắng nghe realtime
    Echo.private('chatbox')
        .listen('NewChatMessage', (e) => {
            appendMessage(e.message, e.from);
        });

    function appendMessage(message, from) {
        const box = document.getElementById('chat-box');
        const div = document.createElement('div');
        div.innerHTML = `<strong>${from}:</strong> ${message}`;
        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
    }
</script>
@endpush
