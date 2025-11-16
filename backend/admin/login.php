<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header('Location: /backend/admin/');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="/assets/custom.css">
    <script src="https://unpkg.com/feather-icons"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function(){ if (window.feather) window.feather.replace(); });
      function togglePass(){
        var p = document.getElementById('password');
        p.type = p.type === 'password' ? 'text' : 'password';
      }
    </script>
  </head>
<body class="admin-login-page">
    <div class="login-container">
        <h2>Admin Login</h2>
        <form id="login-form">
            <div class="form-group input-row">
                <label for="identifier">Username or Email</label>
                <i data-feather="user"></i>
                <input type="text" id="identifier" name="identifier" placeholder="admin or admin@site.test" required>
            </div>
            <div class="form-group input-row">
                <label for="password">Password</label>
                <i data-feather="lock"></i>
                <input type="password" id="password" name="password" placeholder="Enter password" required>
                <span class="toggle-pass" onclick="togglePass()" title="Show/Hide"><i data-feather="eye"></i></span>
            </div>
            <button type="submit" class="btn-accent"><i data-feather="log-in"></i>Login</button>
            <div id="login-status"></div>
        </form>
    </div>
    <script>
        document.getElementById('login-form').addEventListener('submit', function(e) {
            e.preventDefault();
            const statusDiv = document.getElementById('login-status');
            statusDiv.innerHTML = 'Logging in...';

            const formData = new FormData(this);

            fetch('/backend/auth/login.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data && data.ok) {
                    window.location.href = '/backend/admin/';
                } else {
                    const msg = (data && (data.error || data.message)) || 'Login failed';
                    statusDiv.innerHTML = `<p style=\"color: #ff6767;\">${msg}</p>`;
                }
            })
            .catch(error => {
                console.error('Login error:', error);
                statusDiv.innerHTML = '<p style=\"color: #ff6767;\">An unexpected error occurred.</p>';
            });
        });
    </script>
</body>
</html>

