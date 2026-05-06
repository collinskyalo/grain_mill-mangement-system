<?php
include("config/config.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — Grain Mill Management System</title>
  <link rel="stylesheet" href="/grain_system/assets/css/style.css">
</head>
<body class="auth-body">

<div class="auth-container">
  <div class="auth-card">

    <!-- Logo -->
    <div class="auth-logo">
      <div class="auth-logo-placeholder">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 2C12 2 6 7 6 13a6 6 0 0012 0c0-6-6-11-6-11z"/>
          <path d="M12 13v9M9 16l3-3 3 3M8 10l4 3 4-3" stroke="#fff" stroke-width="1.2" fill="none" stroke-linecap="round"/>
        </svg>
      </div>
      <div class="auth-brand-name">GrainMill Pro</div>
      <div class="auth-brand-sub">Management System</div>
    </div>

    <!-- Title -->
    <div class="auth-title">Welcome back</div>
    <div class="auth-subtitle">Sign in to your admin account to continue</div>

    <!-- Alert -->
    <div class="alert" id="loginAlert"></div>

    <!-- Form -->
    <form id="loginForm">
      <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <input type="text" id="username"class="form-input" placeholder="Enter your username" autocomplete="username" required />
      </div>

      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input type="password" id="password" class="form-input"placeholder="Enter your password" autocomplete="current-password" required />
      </div>

      <button type="submit" class="btn btn-primary">Sign In</button>
    </form>

    <div class="auth-footer">
      <p>You don't have an account? 
        <a href="register.php" id="createAccountBtn">Create One</a>
      </p>
    </div>
  </div>
</div>

<script src="/grain_system/assets/js/main.js"></script>
</body>
</html>
