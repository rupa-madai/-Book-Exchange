<?php
require_once 'config.php';
require_once 'functions.php';
if (is_logged_in()) {
  redirect('dashboard.php');
}
$activeTab = 'login';
if (!empty($_SESSION['error_type'])) {
  $activeTab = $_SESSION['error_type']; // 'login' or 'register'
  unset($_SESSION['error_type']);
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Book Xchange</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="landing">
  <header class="topbar">
    <div class="brand">
      <img src="assets/img/logo.jpeg" alt="logo" class="logo">
      <span class="brand-name">Book Xchange</span>
    </div>
    <nav class="nav">
      <a href="#home">Home</a>
      <a href="#about">About Us</a>
      <a href="#auth">Login/Register</a>
    </nav>
  </header>

  <section id="home" class="hero full">
    <div class="hero-content glass">
      <h1>Exchange books—no central admin, just community.</h1>
      <p>Discover, request, and share books worldwide.</p>
      <div class="actions">
        <a href="#about" class="btn">Learn More</a>
        <a href="#auth" class="btn btn-outline">Get Started</a>
      </div>
    </div>
  </section>

  <section id="about" class="about full">
    <div class="about-content glass">
      <h2>About Book Xchange</h2>
      <p>Users register, add books, view others’ books, and send/receive requests. Owners accept or decline—no central
        admin.</p>
      <ul>
        <li><strong>Register & Login:</strong> Create your profile.</li>
        <li><strong>Add Books:</strong> Title, author, edition, condition, picture.</li>
        <li><strong>View & Request:</strong> Browse and request with a message.</li>
        <li><strong>Manage:</strong> Update profile, books, and requests.</li>
      </ul>
    </div>
  </section>

  <section id="auth" class="auth full">
    <div class="auth-wrap glass">
      <?php
      if (!empty($_SESSION['error'])) {
        echo '<div class="alert alert-error" id="flash">' . esc($_SESSION['error']) . '</div>';
        unset($_SESSION['error']);
      }
      if (!empty($_SESSION['success'])) {
        echo '<div class="alert alert-success" id="flash">' . esc($_SESSION['success']) . '</div>';
        unset($_SESSION['success']);
      }
      ?>

      <div class="tabs">
        <button id="tab-login" class="tab active">Login</button>
        <button id="tab-register" class="tab">Register</button>
      </div>

      <!-- Login form visible by default -->
      <div id="login-form">
        <h3>Login</h3>
        <form action="login.php" method="post" class="form">
          <label>Email</label>
          <input type="email" name="email" required>
          <label>Password</label>
          <div class="pw-field">
            <input type="password" name="password" id="login-password" required>
            <span class="pw-emoji" data-target="login-password">🔒</span>
          </div>
          <div class="form-actions btn-group">
            <button class="btn" type="submit">Login</button>
          </div>
        </form>
      </div>

      <!-- Register form hidden initially -->
      <div id="register-form" class="hidden">
        <h3>Register</h3>
        <form action="register.php" method="post" enctype="multipart/form-data" class="form">
          <div class="form-row">
            <div>
              <label>First name</label>
              <input type="text" name="firstname" required>
            </div>
            <div>
              <label>Middle name</label>
              <input type="text" name="middlename">
            </div>
            <div>
              <label>Last name</label>
              <input type="text" name="lastname" required>
            </div>
          </div>
          <div class="form-row-2">
            <div>
              <label>Gender</label>
              <select name="gender">
                <option>Other</option>
                <option>Male</option>
                <option>Female</option>
              </select>
            </div>
            <div>
              <label>Contact</label>
              <input type="text" name="contact">
            </div>
          </div>
          <label>Email</label>
          <input type="email" name="email" required>
          <div class="form-row-2">
            <div>
              <label>Password</label>
              <div class="pw-field">
                <input type="password" name="password" id="reg-password" required>
                <span class="pw-emoji">🔒</span>
              </div>
            </div>
            <div>
              <label>Confirm password</label>
              <div class="pw-field">
                <input type="password" name="confirm_password" id="reg-confirm-password" required>
                <span class="pw-emoji">🔒</span>
              </div>
            </div>
          </div>
          <label>Profile picture (optional)</label>
          <input type="file" name="profile_pic" accept="image/*">
          <div class="form-actions btn-group">
            <button class="btn" type="submit">Register</button>
          </div>
        </form>
      </div>
    </div>
  </section>

  <script src="assets/js/script.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const tabLogin = document.getElementById('tab-login');
      const tabRegister = document.getElementById('tab-register');
      const loginForm = document.getElementById('login-form');
      const registerForm = document.getElementById('register-form');

      tabLogin.addEventListener('click', () => {
        tabLogin.classList.add('active');
        tabRegister.classList.remove('active');
        loginForm.classList.remove('hidden');
        registerForm.classList.add('hidden');
      });

      tabRegister.addEventListener('click', () => {
        tabRegister.classList.add('active');
        tabLogin.classList.remove('active');
        registerForm.classList.remove('hidden');
        loginForm.classList.add('hidden');
      });
    });
  </script>
</body>

</html>