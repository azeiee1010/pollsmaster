<style>
    #chatbot-icon {
        position: fixed;
        bottom: 20px;
        right: 20px;
        cursor: pointer;
        z-index: 9999;
        font-size: 42px;
        background: #007bff;
        color: white;
        width: 65px;
        height: 65px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.25);
        transition: transform 0.2s;
    }

    #chatbot-icon:hover {
        transform: scale(1.1);
    }

    #chatbot-popup {
        display: none;
        position: fixed;
        bottom: 100px;
        right: 20px;
        width: 400px;
        /* wider */
        max-height: 550px;
        background: white;
        border: 1px solid #ccc;
        padding: 15px;
        border-radius: 15px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        font-family: Arial, sans-serif;
    }

    #chat-content {
        flex: 1;
        overflow-y: auto;
        padding: 5px;
        margin-bottom: 10px;
        background: #f9f9f9;
        border-radius: 10px;
    }

    .message {
        padding: 10px 14px;
        border-radius: 15px;
        margin-bottom: 8px;
        max-width: 85%;
        word-wrap: break-word;
        line-height: 1.4;
    }

    .user-msg {
        background-color: #007bff;
        color: white;
        align-self: flex-end;
    }

    .bot-msg {
        background-color: #e9ecef;
        color: #333;
        align-self: flex-start;
    }

    .loader {
        border: 4px solid #f3f3f3;
        border-top: 4px solid #007bff;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        animation: spin 1s linear infinite;
        display: inline-block;
        margin-left: 5px;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    #chat-input {
        width: 100%;
        border: 1px solid #ccc;
        padding: 10px 15px;
        border-radius: 25px;
        outline: none;
        font-size: 14px;
    }

    .bot-msg ul {
        padding-left: 20px;
    }

    .bot-msg li {
        margin-bottom: 6px;
    }

    .bot-msg b,
    .bot-msg h4 {
        color: #007bff;
    }
</style>

<div id="chatbot-icon">💬</div>
<div id="chatbot-popup">
    <div id="chat-content"></div>
    <input type="text" id="chat-input" placeholder="Ask about PollsMaster...">
</div>

<script>
    const chatbotIcon = document.getElementById('chatbot-icon');
    const popup = document.getElementById('chatbot-popup');
    const chatContent = document.getElementById('chat-content');
    const chatInput = document.getElementById('chat-input');

    chatbotIcon.onclick = () => {
        popup.style.display = popup.style.display === 'flex' ? 'none' : 'flex';
    };

    chatInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            let msg = this.value.trim();
            if (!msg) return;
            this.value = '';

            // User message
            let userBubble = document.createElement('div');
            userBubble.classList.add('message', 'user-msg');
            userBubble.innerText = msg;
            chatContent.appendChild(userBubble);
            chatContent.scrollTop = chatContent.scrollHeight;

            // Loader
            let botBubble = document.createElement('div');
            botBubble.classList.add('message', 'bot-msg');
            botBubble.innerHTML = '<span class="loader"></span> PollsMaster Bot is typing...';
            chatContent.appendChild(botBubble);
            chatContent.scrollTop = chatContent.scrollHeight;

            // Fetch response
            fetch('/chatbot', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        message: msg
                    })
                })
                .then(res => res.json())
                .then(data => {
                    botBubble.innerHTML = data.reply; // Render HTML directly
                    chatContent.scrollTop = chatContent.scrollHeight;
                })
                .catch(err => {
                    botBubble.innerHTML = "Oops! Something went wrong.";
                });
        }
    });
</script>
