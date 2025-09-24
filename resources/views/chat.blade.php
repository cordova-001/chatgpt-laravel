<!DOCTYPE html>
<html>
<head>
    <title>Bizplan Chatbot</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: Arial, sans-serif; }
        .chat-box { width: 700px; margin: auto; padding: 10px; border: 1px solid #ccc; }
        .messages { height: 300px; overflow-y: scroll; border: 1px solid #ddd; padding: 10px; }
        .message { margin: 5px 0; }
        .user { text-align: right; color: blue; }
        .bot { text-align: left; color: green; }
        .message.bot {
        text-align: left;
        color: green;
        white-space: pre-wrap; /* ✅ keeps line breaks and spacing */
        .message.bot {
            text-align: left;
            color: green;
            white-space: normal; /* let HTML render naturally */
        }

        .message.bot h3 {
            margin: 10px 0 5px;
            font-size: 16px;
            color: #333;
        }

        .message.bot ul {
            margin-left: 20px;
        }
    }
    </style>
</head>
<body>
    <div class="chat-box">
        <h2>Bizplan Chatbot</h2>
        <div class="messages" id="messages"></div>
        <input type="text" id="messageInput" placeholder="Type a message..." style="width: 80%;">
        {{-- <div class="messages" id="messages"></div> --}}
        <div id="loader" style="display:none; color: gray; font-style: italic;">Bot is typing...</div>

        <button onclick="sendMessage()">Send</button>
    </div>

    <script>
        async function sendMessage() {
            let input = document.getElementById("messageInput");
            let messagesDiv = document.getElementById("messages");
            let loader = document.getElementById("loader");

            let userMessage = input.value;
            if (!userMessage) return;

            // Show user message
            messagesDiv.innerHTML += `<div class="message user">${userMessage}</div>`;
            input.value = "";
            messagesDiv.scrollTop = messagesDiv.scrollHeight;

            // Show loader
            loader.style.display = "block";

            try {
                let response = await fetch("/chat", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ message: userMessage })
                });

                let data = await response.json();

                // Hide loader
                loader.style.display = "none";

                // Show bot reply with preserved formatting
                messagesDiv.innerHTML += `<div class="message bot">${data.reply}</div>`;
                // messagesDiv.innerHTML += `<div class="message bot">${data.reply}</div>`;

                messagesDiv.scrollTop = messagesDiv.scrollHeight;

            } catch (error) {
                loader.style.display = "none";
                messagesDiv.innerHTML += `<div class="message bot" style="color:red;">Error: Could not get response</div>`;
            }
        }

    </script>
</body>
</html>
