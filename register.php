<?php
include("config/config.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register — Grain Mill Management System</title>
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
      <div class="auth-title">Create account</div>
      <div class="auth-subtitle">Register a new admin account</div>

      <!-- Alert -->
      <div class="alert alert-success" id="registerAlert"></div>

      <!-- Form -->
      <form id="registerForm" novalidate>

        <div class="form-group">
          <label class="form-label" for="fullName">Full Name</label>
          <input
            class="form-input"
            type="text"
            id="fullName"
            name="fullName"
            placeholder="Enter your full name"
            autocomplete="name"
            required
          />
        </div>

        <div class="form-group">
          <label class="form-label" for="email">Email Address</label>
          <input
            class="form-input"
            type="email"
            id="email"
            name="email"
            placeholder="you@example.com"
            autocomplete="email"
            required
          />
        </div>

        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <input
            class="form-input"
            type="password"
            id="password"
            name="password"
            placeholder="At least 6 characters"
            autocomplete="new-password"
            required
          />
        </div>

        <div class="form-group">
          <label class="form-label" for="confirmPassword">Confirm Password</label>
          <input
            class="form-input"
            type="password"
            id="confirmPassword"
            name="confirmPassword"
            placeholder="Repeat your password"
            autocomplete="new-password"
            required
          />
        </div>

        <button type="submit" class="btn btn-primary">Create Account</button>
      </form>

      <div class="auth-footer">
        Already have an account? <a href="login.html">Sign in</a>
      </div>

    </div>
  </div>
<script src="/grain_system/assets/js/main.js"></script>
</body>
</html>
