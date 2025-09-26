<?php
require 'config.php';
$logged = isset($_SESSION['user_id']);
$display = $_SESSION['display_name'] ?? '';
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Simple Chat</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <?php if (!$logged): ?>
      <div class="auth">
        <div class="card">
          <h2>Đăng nhập</h2>
          <form id="loginForm">
            <input name="username" placeholder="Username" required>
            <input name="password" type="password" placeholder="Password" required>
            <button type="submit">Login</button>
          </form>
          <p>Chưa có tài khoản? <a href="#" id="showRegister">Đăng ký</a></p>
        </div>

        <div class="card" id="registerCard" style="display:none">
          <h2>Đăng ký</h2>
          <form id="registerForm">
            <input name="username" placeholder="Username" required>
            <input name="display_name" placeholder="Display name (tùy chọn)">
            <input name="password" type="password" placeholder="Password" required>
            <button type="submit">Register</button>
          </form>
          <p>Đã có tài khoản? <a href="#" id="showLogin">Đăng nhập</a></p>
        </div>
      </div>
    <?php else: ?>
      <div class="chat-wrapper">
        <div class="topbar">
          <div>Xin chào, <strong><?=htmlspecialchars($display)?></strong></div>
          <div><a href="logout.php">Logout</a></div>
        </div>

        <div id="messages" class="messages"></div>

        <form id="sendForm" class="sendForm">
          <input id="messageInput" name="message" autocomplete="off" placeholder="Nhập tin nhắn..." />
          <button type="submit">Send</button>
        </form>
      </div>
    <?php endif; ?>
  </div>

  <script>
    const logged = <?= $logged ? 'true' : 'false' ?>;
  </script>
  <script src="script.js"></script>
</body>
</html>
