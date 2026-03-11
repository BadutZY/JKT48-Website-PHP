<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- SweetAlert2 CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <link rel="icon website" type="ico" href="IMG/favicon.ico">
  <style>
    .header-top {
      background: #cf0000;
      padding: 8px 0;
    }
    .header-top .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      text-align: right;
    }
    .header-top a {
      color: white;
      font-size: 12px;
      text-decoration: none;
      margin-left: 15px;
      transition: color 0.3s ease;
    }
    .header-top a:hover {
      color: #1f1f1f;
    }
    .header-top .welcome-user {
      color: #ffffff;
      font-weight: 500;
    }
  </style>
</head>
<body>
  <header>
    <div class="header-top">
      <div class="container">
        <?php if (isset($_SESSION['username'])): ?>
          <span class="welcome-user">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
          <a href="#" id="logoutBtn">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
          <a href="register.php">Register</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="container">
      <div class="logo-nav">
        <div class="logo">
          <a href="index.php"><img src="IMG/Logo.png" alt="JKT48 Logo"></a>
        </div>
        <button class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <nav>
          <ul>
            <li><a href="index.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'class="active"' : ''; ?>>HOME</a></li>
            <li><a href="news.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'news.php') ? 'class="active"' : ''; ?>>NEWS</a></li>
            <li><a href="schedule.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'schedule.php') ? 'class="active"' : ''; ?>>SCHEDULE</a></li>
            <li><a href="member.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'member.php') ? 'class="active"' : ''; ?>>MEMBERS</a></li>
            <li><a href="shop.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'shop.php') ? 'class="active"' : ''; ?>>SHOP</a></li>
            <li><a href="theater.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'theater.php') ? 'class="active"' : ''; ?>>THEATER</a></li>
          </ul>
        </nav>
      </div>
    </div>
  </header>

  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <!-- JS untuk logout dengan SweetAlert -->
  <script>
    const logoutBtn = document.getElementById('logoutBtn');
    
    if (logoutBtn) {
      logoutBtn.addEventListener('click', function(e) {
        e.preventDefault();
        
        Swal.fire({
          title: 'Are you sure?',
          text: "Do you want to logout?",
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#cf0000',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Yes, logout',
          cancelButtonText: 'Cancel'
        }).then((result) => {
          if (result.isConfirmed) {
            fetch('auth.php', { 
              method: 'POST', 
              body: new URLSearchParams('action=logout') 
            })
            .then(response => response.json())
            .then(data => { 
              if (data.success) {
                Swal.fire({
                  icon: 'success',
                  title: 'Logged Out!',
                  text: 'You have been logged out successfully.',
                  confirmButtonColor: '#cf0000',
                  timer: 1500,
                  showConfirmButton: false
                }).then(() => {
                  window.location.href = 'index.php';
                });
              }
            })
            .catch(error => {
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred during logout.',
                confirmButtonColor: '#cf0000'
              });
            });
          }
        });
      });
    }
  </script>