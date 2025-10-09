<style>
    /* Floating Chatbot Icon */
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

    /* Popup Window */
    #chatbot-popup {
        display: none;
        position: fixed;
        bottom: 100px;
        right: 20px;
        width: 400px;
        max-height: 550px;
        background: #ffffff;
        border: 1px solid #ccc;
        padding: 15px;
        border-radius: 15px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        font-family: "Segoe UI", Arial, sans-serif;
    }

    /* Chat content area */
    #chat-content {
        flex: 1;
        overflow-y: auto;
        padding: 5px;
        margin-bottom: 10px;
        background: #f9f9f9;
        border-radius: 10px;
        scrollbar-width: thin;
    }

    /* Message bubbles */
    .message {
        padding: 10px 14px;
        border-radius: 15px;
        margin-bottom: 8px;
        max-width: 85%;
        word-wrap: break-word;
        line-height: 1.3;
    }

    .user-msg {
        background-color: #007bff;
        color: white;
        align-self: flex-end;
    }

    .bot-msg {
        background-color: #eef3fc;
        color: #222;
        align-self: flex-start;
        border: 1px solid #cfd8e3;
    }

    /* Adjust spacing for lines and paragraphs */
    .bot-msg br {
        line-height: 0;
        margin: 0;
        padding: 0;
    }

    .bot-msg p {
        margin: 3px 0;
    }

    /* Loader (typing animation) */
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
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Input box */
    #chat-input {
        width: 100%;
        border: 1px solid #ccc;
        padding: 10px 15px;
        border-radius: 25px;
        outline: none;
        font-size: 14px;
    }

    /* Enhanced bot message formatting */
    .bot-msg ul {
        padding-left: 20px;
        margin: 5px 0;
    }

    .bot-msg li {
        margin-bottom: 3px;
    }

    .bot-msg b,
    .bot-msg strong {
        color: #0056b3;
        font-weight: 600;
    }

    .bot-msg h4 {
        margin: 5px 0 3px 0;
        font-size: 15px;
        color: #0056b3;
        font-weight: bold;
    }
</style>

<!-- Chatbot icon -->
<div id="chatbot-icon">💬</div>

<!-- Chatbot popup -->
<div id="chatbot-popup">
    <div id="chat-content"></div>
    <input type="text" id="chat-input" placeholder="Ask about PollsMaster...">
</div>

<script>
    const chatbotIcon = document.getElementById('chatbot-icon');
    const popup = document.getElementById('chatbot-popup');
    const chatContent = document.getElementById('chat-content');
    const chatInput = document.getElementById('chat-input');

    // Toggle popup visibility
    chatbotIcon.onclick = () => {
        popup.style.display = popup.style.display === 'flex' ? 'none' : 'flex';
    };

    // Handle user input and send message
    chatInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            let msg = this.value.trim();
            if (!msg) return;
            this.value = '';

            // Append user message
            let userBubble = document.createElement('div');
            userBubble.classList.add('message', 'user-msg');
            userBubble.innerText = msg;
            chatContent.appendChild(userBubble);
            chatContent.scrollTop = chatContent.scrollHeight;

            // Loader bubble
            let botBubble = document.createElement('div');
            botBubble.classList.add('message', 'bot-msg');
            botBubble.innerHTML = '<span class="loader"></span> PollsMaster Bot is typing...';
            chatContent.appendChild(botBubble);
            chatContent.scrollTop = chatContent.scrollHeight;

            // Send request to backend
            fetch('/chatbot', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ message: msg })
            })
            .then(res => res.json())
            .then(data => {
                let formatted = data.reply
                    .replace(/\*\*(.*?)\*\*/g, '<b>$1</b>') // **bold**
                    // .replace(/\n/g, '<br>')                // new lines
                    .replace(/(^|\n)([A-Z][a-zA-Z\s]+:)/g, '$1<h4>$2</h4>'); // section titles

                botBubble.innerHTML = formatted;
                chatContent.scrollTop = chatContent.scrollHeight;
            })
            .catch(err => {
                botBubble.innerHTML = "⚠️ Oops! Something went wrong.";
            });
        }
    });
</script>
