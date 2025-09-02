<?php 
require 'database.php';
require 'auth.php';

$db = (new database())->getConnection(); // Use getConnection() as per your updated Database class
$auth = new auth($db);

if (!$auth->isLoggedIn()) { // Redirect if NOT logged in
  header('Location: login.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <title>Dashboard</title>
  <style>
    body {
      background-color: #07111aff;
    }
    .dashboard-container {
      max-width: 800px;
      margin: 3rem auto;
    }
    .user-card {
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .logout-btn {
      margin-top: 1rem;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-info">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Dashboard</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="dashboard-container">
    <div class="card user-card mb-4">
      <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Profile</h4>
      </div>
      <div class="card-body text-center">
        <div class="mb-3">
          <i class="fas fa-user-circle fa-5x text-primary"></i>
        </div>
        <h5 class="card-title mb-3">Welcome, <?php echo htmlspecialchars($auth->user()); ?></h5>
        <p class="card-text text-muted">You have successfully logged in to your secure dashboard.</p>
        <a href="logout.php" class="btn btn-danger logout-btn">
          <i class="fas fa-sign-out-alt me-2"></i>Sign out
        </a>
      </div>
    </div>

    
  </div>

  <!-- Footer -->
  <footer class="text-center text-muted py-3 mt-5">
    <p class="mb-0">© 2025 Your Company. All rights reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
