<!DOCTYPE html>
<html>
<head>
    <title>Chat App</title>
    <link rel="stylesheet" href="./style/style.css">
</head>
<body>
<script>

const user = JSON.parse(localStorage.getItem('user'));
if (!user || !user.token) {
    window.location.href = './auth/login.php';
}
const userId = user.id;
const token = user.token;
</script>
<div class="chat-container">
    <div class="sidebar">
        <h3>Chats</h3>
        <ul id="userList">
            <li>Loading users...</li>
        </ul>
        <button onclick="logout()">Logout</button>
        <div class="current-user">
            <span id="currentUsername"></span>
        </div>
    </div>
    <div class="chat-box">
    <div id="chatHeader" class="chat-header">Select a user to start chat</div>
        <div id="chatMessages"></div>
        <div class="chat-input">
            <input type="text" id="messageInput" placeholder="Type a message...">
            <button onclick="sendMessage()">Send</button>
        </div>
    </div>
</div>
<script>

document.addEventListener('DOMContentLoaded', function() {

    document.getElementById('currentUsername').innerHTML = `
        <span class="user-dot online"></span>
        <img src="${user.profile_pic ? user.profile_pic : 'uploads/default_avatar.png'}" class="avatar"> ${user.username}
    `;

    fetch(`ajax/getUsers.php?token=${encodeURIComponent(token)}`)
        .then(res => res.json())
        .then(data => {
            const userList = document.getElementById('userList');
            userList.innerHTML = '';
            if (data.status === 'error' || data.length === 0) {
                userList.innerHTML = '<li>No other users found.</li>';
                return;
            }

            if (!window.userListCache) window.userListCache = {};
                data.forEach(u => {
                    window.userListCache[u.id] = u;
                    if (u.id == userId) return;
                    const li = document.createElement('li');
                    li.innerHTML = `<span class="user-dot ${u.online ? 'online' : 'offline'}"></span>
                        <img src="${u.profile_pic ? u.profile_pic : 'uploads/default_avatar.png'}" class="avatar"> ${u.username}
                        ${u.unread_count > 0 ? `<span class="unread-badge">${u.unread_count}</span>` : ''}`;
                    li.onclick = function() { openChat(u.id, u.username, u.profile_pic); };
                    userList.appendChild(li);
                });
        })
        .catch(() => {
            document.getElementById('userList').innerHTML = '<li>Error loading users.</li>';
        });
});
</script>
<script src="./js/script.js"></script>
</body>
</html>