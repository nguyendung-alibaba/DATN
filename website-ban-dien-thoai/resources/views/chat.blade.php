<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Chatbot Widget</title>
    <style>
        /* Reset và base styles */
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            /* background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); */
            min-height: 100vh;
            padding: 20px;
        }

        /* Chatbot container styles */
        #chatbot-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        /* Chat button (khi thu gọn) */
        #chat-toggle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        #chat-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.6);
        }

        #chat-toggle::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        #chat-toggle:hover::before {
            left: 100%;
        }

        /* Chat container (khi mở rộng) */
        #chatbot-container {
            width: 380px;
            height: 500px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            display: none;
            flex-direction: column;
            overflow: hidden;
            animation: slideUp 0.3s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Header */
        .chatbot-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .chatbot-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="80" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="60" r="1" fill="rgba(255,255,255,0.1)"/></svg>');
        }

        .header-content {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .bot-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 20px;
        }

        .header-text h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .header-text p {
            margin: 0;
            font-size: 12px;
            opacity: 0.9;
        }

        .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
            position: relative;
            z-index: 1;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Chat box */
        #chat-box {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f8f9ff;
            position: relative;
        }

        #chat-box::-webkit-scrollbar {
            width: 6px;
        }

        #chat-box::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        #chat-box::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 3px;
        }

        /* Message styles */
        .message {
            margin: 15px 0;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .user-message {
            text-align: right;
        }

        .bot-message {
            text-align: left;
        }

        .message-bubble {
            display: inline-block;
            max-width: 80%;
            padding: 12px 16px;
            border-radius: 18px;
            position: relative;
            word-wrap: break-word;
        }

        .user-message .message-bubble {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom-right-radius: 6px;
        }

        .bot-message .message-bubble {
            background: white;
            color: #333;
            border: 1px solid #e1e5e9;
            border-bottom-left-radius: 6px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .message-time {
            font-size: 11px;
            opacity: 0.6;
            margin-top: 4px;
        }

        /* Input area */
        .chatbot-input {
            padding: 20px;
            background: white;
            border-top: 1px solid #e1e5e9;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        #chat-input {
            flex: 1;
            border: 2px solid #e1e5e9;
            border-radius: 25px;
            padding: 12px 20px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
            background: #f8f9ff;
        }

        #chat-input:focus {
            border-color: #667eea;
            background: white;
        }

        #send-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            font-size: 18px;
        }

        #send-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        #send-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* Loading animation */
        .typing-indicator {
            display: none;
            padding: 15px 0;
        }

        .typing-dots {
            display: inline-block;
            width: 40px;
            text-align: left;
        }

        .typing-dots span {
            display: inline-block;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #667eea;
            margin: 0 1px;
            animation: typing 1.4s infinite ease-in-out;
        }

        .typing-dots span:nth-child(1) { animation-delay: -0.32s; }
        .typing-dots span:nth-child(2) { animation-delay: -0.16s; }

        @keyframes typing {
            0%, 80%, 100% {
                transform: scale(0.8);
                opacity: 0.5;
            }
            40% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Welcome message */
        .welcome-message {
            text-align: center;
            color: #666;
            font-style: italic;
            margin: 20px 0;
        }

        /* Responsive design */
        @media (max-width: 480px) {
            #chatbot-widget {
                bottom: 10px;
                right: 10px;
                left: 10px;
            }

            #chatbot-container {
                width: 100%;
                height: 70vh;
                border-radius: 15px;
            }

            #chat-toggle {
                width: 55px;
                height: 55px;
                font-size: 22px;
            }
        }

        /* Notification badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ff4757;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: none;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <!-- Chatbot Widget -->
    <div id="chatbot-widget">
        <!-- Chat toggle button -->
        <button id="chat-toggle">
            <span id="toggle-icon">💬</span>
            <div class="notification-badge" id="notification-badge">1</div>
        </button>

        <!-- Chat container -->
        <div id="chatbot-container">
            <div class="chatbot-header">
                <div class="header-content">
                    <div class="bot-avatar">🤖</div>
                    <div class="header-text">
                        <h3>Chatbot Hỗ Trợ</h3>
                        <p>Luôn sẵn sàng giúp đỡ bạn</p>
                    </div>
                </div>
                <button class="close-btn" id="close-chat">×</button>
            </div>
            
            <div id="chat-box">
                <div class="welcome-message">
                    👋 Xin chào! Tôi có thể giúp gì cho bạn?
                </div>
            </div>

            <div class="typing-indicator" id="typing-indicator">
                <div class="message bot-message">
                    <div class="message-bubble">
                        <div class="typing-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="chatbot-input">
                <input type="text" id="chat-input" placeholder="Nhập tin nhắn của bạn...">
                <button id="send-btn" disabled>
                    <span>➤</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const chatWidget = document.getElementById("chatbot-widget");
            const toggleBtn = document.getElementById("chat-toggle");
            const chatContainer = document.getElementById("chatbot-container");
            const closeBtn = document.getElementById("close-chat");
            const sendBtn = document.getElementById("send-btn");
            const input = document.getElementById("chat-input");
            const chatBox = document.getElementById("chat-box");
            const typingIndicator = document.getElementById("typing-indicator");
            const toggleIcon = document.getElementById("toggle-icon");
            const notificationBadge = document.getElementById("notification-badge");

            let isOpen = false;
            let hasNewMessage = false;

            // Toggle chat visibility
            toggleBtn.addEventListener("click", () => {
                isOpen = !isOpen;
                if (isOpen) {
                    chatContainer.style.display = "flex";
                    toggleBtn.style.display = "none";
                    input.focus();
                    hideNotification();
                } else {
                    chatContainer.style.display = "none";
                    toggleBtn.style.display = "flex";
                }
            });

            closeBtn.addEventListener("click", () => {
                isOpen = false;
                chatContainer.style.display = "none";
                toggleBtn.style.display = "flex";
            });

            // Input events
            sendBtn.addEventListener("click", sendMessage);

            input.addEventListener("keypress", function(e) {
                if (e.key === "Enter" && !sendBtn.disabled) {
                    sendMessage();
                }
            });

            input.addEventListener("input", function() {
                sendBtn.disabled = !this.value.trim();
                sendBtn.style.opacity = this.value.trim() ? "1" : "0.6";
            });

            // Show notification
            function showNotification() {
                if (!isOpen) {
                    notificationBadge.style.display = "flex";
                    hasNewMessage = true;
                }
            }

            function hideNotification() {
                notificationBadge.style.display = "none";
                hasNewMessage = false;
            }

            // Generate unique session ID
            const sessionId = 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            let messageCount = 0;

            // Send message function
            async function sendMessage() {
                let text = input.value.trim();
                if (!text || sendBtn.disabled) return;

                messageCount++;
                console.log(`Sending message #${messageCount}:`, text);

                // Disable input during sending
                sendBtn.disabled = true;
                input.disabled = true;

                appendMessage("user", text);
                input.value = "";

                // Show typing indicator
                showTyping();

                try {
                    const requestBody = {
                        message: text,
                        sessionId: sessionId,
                        messageId: messageCount
                    };

                    console.log("Request body:", requestBody);

                    const res = await fetch("http://localhost:3000/chat", {
                        method: "POST",
                        headers: { 
                            "Content-Type": "application/json",
                            "Accept": "application/json"
                        },
                        body: JSON.stringify(requestBody)
                    });

                    console.log("Response status:", res.status);
                    console.log("Response headers:", Object.fromEntries(res.headers.entries()));

                    if (!res.ok) {
                        const errorText = await res.text();
                        console.error("Server error response:", errorText);
                        throw new Error(`HTTP ${res.status}: ${errorText}`);
                    }

                    const responseText = await res.text();
                    console.log("Raw response:", responseText);

                    let data;
                    try {
                        data = JSON.parse(responseText);
                    } catch (parseErr) {
                        console.error("JSON parse error:", parseErr);
                        throw new Error("Server không trả về JSON hợp lệ");
                    }

                    console.log("Parsed response:", data);
                    
                    hideTyping();
                    
                    // Kiểm tra response structure với nhiều field có thể
                    const botReply = data.reply || data.response || data.message || data.answer || 
                                   (typeof data === 'string' ? data : "⚠️ Bot chưa trả lời.");
                    
                    console.log("Bot reply:", botReply);
                    appendMessage("bot", botReply);
                    
                    // Show notification if chat is closed
                    if (!isOpen) {
                        showNotification();
                    }

                } catch (err) {
                    console.error("Chat error details:", err);
                    hideTyping();
                    appendMessage("bot", `⚠️ Lỗi: ${err.message}`);
                } finally {
                    // Re-enable input
                    input.disabled = false;
                    sendBtn.disabled = false;
                    input.focus();
                }
            }

            function showTyping() {
                typingIndicator.style.display = "block";
                chatBox.scrollTop = chatBox.scrollHeight;
            }

            function hideTyping() {
                typingIndicator.style.display = "none";
            }

            function appendMessage(sender, message) {
                const messageDiv = document.createElement("div");
                messageDiv.className = `message ${sender}-message`;
                
                const time = new Date().toLocaleTimeString('vi-VN', { 
                    hour: '2-digit', 
                    minute: '2-digit' 
                });

                messageDiv.innerHTML = `
                    <div class="message-bubble">
                        ${message}
                    </div>
                    <div class="message-time">${time}</div>
                `;

                chatBox.appendChild(messageDiv);
                chatBox.scrollTop = chatBox.scrollHeight;

                // Hide welcome message after first interaction
                const welcomeMsg = chatBox.querySelector('.welcome-message');
                if (welcomeMsg && sender === 'user') {
                    welcomeMsg.style.display = 'none';
                }
            }

            // Auto-show notification after page load (demo)
            setTimeout(() => {
                if (!isOpen) {
                    showNotification();
                }
            }, 3000);

            // Click outside to close
            document.addEventListener('click', (e) => {
                if (isOpen && !chatWidget.contains(e.target)) {
                    isOpen = false;
                    chatContainer.style.display = "none";
                    toggleBtn.style.display = "flex";
                }
            });

            // Prevent chat container clicks from bubbling
            chatContainer.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        });
    </script>
</body>
</html>