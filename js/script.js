let currentReceiver = null;

let userListCache = {};

function openChat(id, username, profile_pic) {
    currentReceiver = id;

    let avatar = profile_pic ? profile_pic : (userListCache[id] && userListCache[id].profile_pic ? userListCache[id].profile_pic : 'uploads/default_avatar.png');
    document.getElementById("chatHeader").innerHTML = `
        <img src="${avatar}" class="avatar-msg" style="width:36px;height:36px;vertical-align:middle;margin-right:10px;">
        <span style="font-size:1.2em;font-weight:bold;vertical-align:middle;">${username}</span>
    `;
    loadMessages();
}

function logout() {
    fetch("auth/logout.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `token=${encodeURIComponent(token)}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            localStorage.removeItem("user");
            window.location.href = "./auth/login.php";
        }
    });
}

function sendMessage() {
    if (!currentReceiver) {
        alert("Select a user first!");
        return;
    }
    let msg = document.getElementById("messageInput").value.trim();
    if (msg === "") return;
    let formData = new FormData();
    formData.append("receiver_id", currentReceiver);
    formData.append("message", msg);
    formData.append("token", token);
    fetch("ajax/sendMessage.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            document.getElementById("messageInput").value = "";
            loadMessages();
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(err => console.error(err));
}

function updateUserListCache(data) {
    userListCache = {};
    data.forEach(u => {
        userListCache[u.id] = u;
    });
}

function loadMessages() {
    if (!currentReceiver) return;
    fetch(`ajax/getMessage.php?receiver_id=${currentReceiver}&token=${encodeURIComponent(token)}`)
        .then(res => res.json())
        .then(data => {
            let chatBox = document.getElementById("chatMessages");
            chatBox.innerHTML = "";
            if (data.status === "error" || data.length === 0) {
                chatBox.innerHTML = "<div class='no-messages'>No messages yet.</div>";
                return;
            }
            data.forEach(msg => {
                let div = document.createElement("div");
                let isSent = (msg.sender_id == userId);
                div.className = isSent ? "message sent" : "message received";
                let status = "";
                if (isSent) {
                    status = msg.is_read == 1
                        ? "<span class='msg-status seen' title='Seen'>&#10003;&#10003;</span>"
                        : "<span class='msg-status delivered' title='Delivered'>&#10003;</span>";
                }

                let avatar = msg.profile_pic ? msg.profile_pic : 'uploads/default_avatar.jpg';
                let avatarHtml = `<img src="${avatar}" class="avatar-msg" style="${isSent ? 'float:right;margin-left:10px;margin-right:0;' : 'float:left;margin-right:10px;'}width:32px;height:32px;">`;
                div.innerHTML = `
                    ${avatarHtml}
                    <div class="msg-content">
                        ${msg.message}
                        <br>
                        <span class='msg-time'>${new Date(msg.created_at).toLocaleString()}</span>
                        ${status}
                    </div>
                    <div class="msg-menu">
                        <button class="msg-options-btn">...</button>
                        <div class="msg-options-list" style="display:none;">
                            <button class="delete-msg-btn">Delete</button>
                        </div>
                    </div>
                `;
                chatBox.appendChild(div);

                let optionsBtn = div.querySelector('.msg-options-btn');
                let optionsList = div.querySelector('.msg-options-list');
                optionsBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    document.querySelectorAll('.msg-options-list').forEach(el => el.style.display = 'none');
                    optionsList.style.display = optionsList.style.display === 'block' ? 'none' : 'block';
                });

                document.addEventListener('click', function() {
                    optionsList.style.display = 'none';
                });

                if (isSent) {
                    div.querySelector('.delete-msg-btn').addEventListener('click', function() {
                        deleteMessage(msg.id);
                    });
                } else {
                    div.querySelector('.delete-msg-btn').style.display = 'none';
                }
            });
            chatBox.scrollTop = chatBox.scrollHeight;
        })
        .catch(err => console.error(err));
}

function deleteMessage(msgId) {
    if (!confirm('Delete this message?')) return;
    fetch('ajax/deleteMessage.php', {
        method: 'POST',
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `token=${encodeURIComponent(token)}&msg_id=${encodeURIComponent(msgId)}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            loadMessages();
        } else {
            alert('Could not delete message.');
        }
    });
}

// Enter key
document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("messageInput");
    input.addEventListener("keypress", function(e){
        if(e.key === "Enter") {
            e.preventDefault();
            sendMessage();
        }
    });
    setInterval(loadMessages, 2000);
});