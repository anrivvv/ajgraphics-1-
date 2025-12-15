<?php session_start(); ?>

<?php if (isset($_SESSION['logged_in']) && $_SESSION['username'] == 'admin'): ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AJ Graphics - Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root { 
      --sidebar-width: 250px;
      --success-color: #1cc88a;
      --info-color: #36b9cc;
      --warning-color: #f6c23e;
      --danger-color: #e74a3b;
      --light-bg: #f8f9fc;
      --card-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f5f7fa;
      color: #4a4a4a;
      display: flex;
      min-height: 100vh;
    }
    
    .main-content {
      margin-left: var(--sidebar-width);
      flex: 1;
      transition: all 0.3s;
    }
    
    .dashboard-container {
      max-width: 1400px;
      margin: 2rem auto;
      padding: 2.5rem;
    }
    
    /* Sidebar styles */
    .sidebar {
        width: var(--sidebar-width);
        background: #fff;
        box-shadow: var(--card-shadow);
        position: fixed;
        height: 100vh;
        transition: all 0.3s;
        z-index: 1000;
        display: flex;
        flex-direction: column;
    }
    
    .sidebar-header {
        padding: 1rem;
        background: var(--primary-color);
        color: white;
        text-align: center;
    }
    
    .sidebar-header img {
        max-height: 50px;
        max-width: 100%;
    }
    
    .sidebar-menu {
        padding: 0 1rem;
        flex: 1;
        overflow-y: auto;
    }
    
    .sidebar-footer {
        padding: 1rem;
        border-top: 1px solid #e3e6f0;
        background: #f8f9fc;
    }
    
    .nav-link {
        color: #6e707e;
        padding: 0.75rem 1rem;
        margin: 0.25rem 0;
        border-radius: 0.35rem;
        display: flex;
        align-items: center;
        transition: all 0.2s;
    }
    
    .nav-link:hover, .nav-link.active {
        background-color: rgba(50, 205, 50, 0.1);
        color: var(--primary-color);
    }
    
    .nav-link i {
        margin-right: 0.5rem;
        font-size: 1rem;
    }
    
    /* Dashboard content styles */
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid #e3e6f0;
    }
    
    .page-title {
      font-weight: 600;
      color: #2e3a4d;
      margin-bottom: 0;
    }
    
    .page-subtitle {
      color: #6e707e;
      font-size: 0.9rem;
    }
    
    .card {
      border: none;
      border-radius: 0.5rem;
      box-shadow: var(--card-shadow);
      margin-bottom: 2rem;
    }
    
    .card-header {
      background-color: white;
      border-bottom: 1px solid #e3e6f0;
      padding: 1.25rem 1.5rem;
      font-weight: 600;
      color: #4a4a4a;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .card-body {
      padding: 1.5rem;
    }
    
    .stats-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .stat-card {
      background: white;
      border-radius: 0.5rem;
      padding: 1.5rem;
      box-shadow: var(--card-shadow);
      text-align: center;
      transition: transform 0.2s;
    }
    
    .stat-card:hover {
      transform: translateY(-3px);
    }
    
    .stat-card i {
      font-size: 2rem;
      margin-bottom: 1rem;
      color: var(--primary-color);
    }
    
    .stat-card h3 {
      font-size: 1.75rem;
      margin: 0.5rem 0;
      color: #2e3a4d;
    }
    
    .stat-card p {
      color: #6e707e;
      margin: 0;
    }
    
    .quick-actions {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    
    .quick-action-btn {
      padding: 1.5rem;
      border-radius: 0.5rem;
      background: white;
      border: none;
      box-shadow: var(--card-shadow);
      text-align: center;
      transition: transform 0.2s;
      text-decoration: none;
      color: inherit;
    }
    
    .quick-action-btn:hover {
      transform: translateY(-3px);
      color: inherit;
    }
    
    .quick-action-btn i {
      font-size: 2rem;
      margin-bottom: 1rem;
      color: var(--primary-color);
    }
    
    .quick-action-btn .btn-text {
      font-weight: 500;
      color: #4a4a4a;
    }
    
    .table-responsive {
      border-radius: 0.35rem;
      overflow: hidden;
    }
    
    .table {
      margin-bottom: 0;
    }
    
    .table thead th {
      background-color: var(--light-bg);
      color: #4a4a4a;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.75rem;
      letter-spacing: 0.5px;
      border-bottom-width: 1px;
      padding: 1rem 1.25rem;
    }
    
    .table tbody td {
      padding: 1.25rem;
      vertical-align: middle;
      border-color: #e3e6f0;
    }
    
    .table tbody tr:hover {
      background-color: rgba(50, 205, 50, 0.05);
    }
    
    .status-badge {
      display: inline-block;
      padding: 0.35rem 0.65rem;
      border-radius: 0.25rem;
      font-size: 0.75rem;
      font-weight: 600;
    }
    
    .status-pending {
      background-color: rgba(246, 194, 62, 0.1);
      color: var(--warning-color);
    }
    
    .status-completed {
      background-color: rgba(28, 200, 138, 0.1);
      color: var(--success-color);
    }
    
    .status-cancelled {
      background-color: rgba(231, 74, 59, 0.1);
      color: var(--danger-color);
    }
    
    @media (max-width: 768px) {
      body {
          flex-direction: column;
      }
      
      .sidebar {
          width: 100%;
          height: auto;
          position: relative;
      }
      
      .main-content {
          margin-left: 0;
      }
      
      .dashboard-container {
        padding: 1.5rem;
      }
      
      .stats-container,
      .quick-actions {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <?php include_once "sidebar.php"; ?>
  
  <!-- Main Content -->
  <div class="main-content">
    <?php include_once "navbar.php"?>

    <div class="dashboard-container">
      <div class="page-header">
        <div>
          <h1 class="page-title">Admin Dashboard</h1>
          <p class="page-subtitle">Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
        </div>
      </div>

      <?php
      include_once "get_db.inc.php";
      
      // Total Orders
      $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
      $total_orders = $stmt->fetchColumn();
      
      // Total Users
      $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE username != 'admin'");
      $total_users = $stmt->fetchColumn();
      
      // Total Items
      $stmt = $pdo->query("SELECT COUNT(*) FROM item");
      $total_items = $stmt->fetchColumn();
      
      // Total Revenue
      $stmt = $pdo->query("SELECT COALESCE(SUM(total_price), 0) FROM order_items");
      $total_revenue = $stmt->fetchColumn();
      ?>

      <div class="stats-container">
        <div class="stat-card">
          <i class="bi bi-cart-check"></i>
          <h3><?= $total_orders ?></h3>
          <p>Total Orders</p>
        </div>
        
        <div class="stat-card">
          <i class="bi bi-people"></i>
          <h3><?= $total_users ?></h3>
          <p>Total Users</p>
        </div>
        
        <div class="stat-card">
          <i class="bi bi-box-seam"></i>
          <h3><?= $total_items ?></h3>
          <p>Total Items</p>
        </div>
        
        <div class="stat-card">
          <i class="bi bi-currency-dollar"></i>
          <h3>₱<?= number_format($total_revenue, 2) ?></h3>
          <p>Total Revenue</p>
        </div>
      </div>

      <div class="quick-actions">
        <a href="manage_orders.php" class="quick-action-btn">
          <i class="bi bi-cart-check"></i>
          <div class="btn-text">Manage Orders</div>
        </a>
        <a href="manage_users.php" class="quick-action-btn">
          <i class="bi bi-people"></i>
          <div class="btn-text">Manage Users</div>
        </a>
        <a href="manage_items.php" class="quick-action-btn">
          <i class="bi bi-box-seam"></i>
          <div class="btn-text">Manage Items</div>
        </a>
        <a href="transaction_form.php" class="quick-action-btn">
          <i class="bi bi-credit-card"></i>
          <div class="btn-text">Transactions</div>
        </a>
      </div>

      <div class="card">
        <div class="card-header">
          <span><i class="bi bi-clock-history me-2"></i>Recent Orders</span>
          <a href="manage_orders.php" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Order #</th>
                  <th>Customer</th>
                  <th>Date</th>
                  <th>Status</th>
                  <th>Total</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $sql = 'SELECT o.*, u.username, COALESCE(SUM(oi.total_price), 0) as total 
                        FROM orders o 
                        LEFT JOIN users u ON o.user_id = u.id 
                        LEFT JOIN order_items oi ON o.id = oi.order_id 
                        GROUP BY o.id 
                        ORDER BY o.order_date DESC 
                        LIMIT 5';
                $stmt = $pdo->prepare($sql);
                $stmt->execute();
                $recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $num = 1;
                ?>

                <?php foreach ($recent_orders as $order): ?>
                  <tr>
                    <td>#<?= htmlspecialchars($num++) ?></td>
                    <td><?= htmlspecialchars($order['username']) ?></td>
                    <td><?= htmlspecialchars($order['order_date']) ?></td>
                    <td>
                      <span class="status-badge status-<?= $order['status'] ?>">
                        <?= ucfirst(htmlspecialchars($order['status'])) ?>
                      </span>
                    </td>
                    <td>₱<?= number_format($order['total'], 2) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Toggle sidebar on mobile
    document.addEventListener('DOMContentLoaded', function() {
      const sidebar = document.getElementById('sidebar');
      const navbarToggler = document.querySelector('.navbar-toggler');
      
      if (navbarToggler) {
        navbarToggler.addEventListener('click', function() {
          sidebar.classList.toggle('active');
        });
      }
      
      // Highlight active link based on current page
      const currentPage = location.pathname.split('/').pop();
      const navLinks = document.querySelectorAll('.nav-link');
      
      navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPage) {
          link.classList.add('active');
        } else {
          link.classList.remove('active');
        }
      });
    });
  </script>
</body>
</html>

<?php else: ?>
<?php header('Location: home.php'); ?>
<?php endif; ?>