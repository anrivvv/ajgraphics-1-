<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Account | AJ Graphics</title>
  <link rel="stylesheet" href="accounts.css">
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include_once "navbar.php"?>

<div class="account-container">
  <div class="account-wrapper">
    <?php if(isset($_SESSION['logged_in'])): ?>
    
    <!-- Account Header -->
    <div class="account-header">
      <h1><i class="fas fa-user-circle"></i> My Account</h1>
      <p>Welcome back, <?=htmlspecialchars($_SESSION['username'])?>!</p>
    </div>
    
    <!-- Account Info Card -->
    <div class="account-card">
      <div class="account-card-header">
        <h2><i class="fas fa-id-card"></i> Personal Information</h2>
        
      </div>
      <div class="account-card-body">
        <div class="info-item">
          <div class="info-label"><i class="fas fa-user"></i> Name:</div>
          <div class="info-value" id="nameValue"><?=htmlspecialchars($_SESSION['username'])?></div>
          <input type="text" class="info-edit" id="nameEdit" value="<?=htmlspecialchars($_SESSION['username'])?>" style="display:none;">
        </div>
        
        <div class="info-item">
          <div class="info-label"><i class="fas fa-envelope"></i> Email:</div>
          <div class="info-value" id="emailValue"><?=htmlspecialchars($_SESSION['email'])?></div>
          <input type="email" class="info-edit" id="emailEdit" value="<?=htmlspecialchars($_SESSION['email'])?>" style="display:none;">
        </div>
        
        <div class="info-item">
          <div class="info-label"><i class="fas fa-phone"></i> Phone:</div>
          <div class="info-value" id="phoneValue"><?=htmlspecialchars($_SESSION['phone_number'])?></div>
          <input type="tel" class="info-edit" id="phoneEdit" value="<?=htmlspecialchars($_SESSION['phone_number'])?>" style="display:none;">
        </div>
        
        <div class="info-actions" id="infoActions" style="display:none;">
          <button class="btn-save" id="saveInfoBtn">Save Changes</button>
          <button class="btn-cancel" id="cancelEditBtn">Cancel</button>
        </div>
      </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="quick-actions">
      <a href="select_category.php" class="action-btn">
        <i class="fas fa-shopping-bag"></i>
        <span>Continue Shopping</span>
      </a>
      <form action="logout.inc.php" method="post" class="action-btn">
        <button type="submit">
          <i class="fas fa-sign-out-alt"></i>
          <span>Logout</span>
        </button>
      </form>
    </div>
    
    <!-- Orders Section -->
    <div class="orders-section">
      <div class="section-header">
        <h2><i class="fas fa-clipboard-list"></i> Order History</h2>  
      </div>
      
      <?php 
        include_once "get_db.inc.php";
        $user_id = $_SESSION['user_id'];
        $sql = 'SELECT o.*, COALESCE(SUM(oi.total_price), 0) as total 
                FROM orders o 
                LEFT JOIN order_items oi ON o.id = oi.order_id 
                WHERE o.user_id = ? 
                GROUP BY o.id 
                ORDER BY o.order_date DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        $user_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if(empty($user_orders)): 
      ?>
        <div class="no-orders">
          <i class="fas fa-box-open"></i>
          <h3>No Orders Yet</h3>
          <p>You haven't placed any orders yet. Start shopping now!</p>
          <a href="select_category.php" class="btn-shop">Shop Now</a>
        </div>
      <?php else: ?>
        <div class="orders-list">
          <?php foreach ($user_orders as $order): ?>
            <div class="order-card">
              <div class="order-header">
                <div class="order-number">Order #<?= $order['id'] ?></div>
                <div class="order-date"><?= date('F j, Y', strtotime($order['order_date'])) ?></div>
                <div class="order-status <?= strtolower($order['status']) ?>">
                  <?= ucfirst(htmlspecialchars($order['status'])) ?>
                </div>
              </div>
              
              <div class="order-body">
                <div class="order-total">
                  <span>Total:</span>
                  <span class="amount">₱<?= number_format($order['total'], 2) ?></span>
                </div>
                
                <button class="btn-view-items" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#items-<?= $order['id'] ?>" aria-expanded="false">
                  <i class="fas fa-chevron-down"></i> View Items
                </button>
              </div>
              
              <div class="collapse order-items-collapse" id="items-<?= $order['id'] ?>">
                <div class="order-items">
                  <?php
                  $items_sql = 'SELECT oi.*, i.name as item_name, i.image 
                              FROM order_items oi 
                              LEFT JOIN item i ON oi.item_id = i.id 
                              WHERE oi.order_id = ?';
                  $items_stmt = $pdo->prepare($items_sql);
                  $items_stmt->execute([$order['id']]);
                  $items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
                  ?>
                  <?php foreach ($items as $item): ?>
                    <div class="order-item">
                      <img src="/uploads/<?= htmlspecialchars($item['image'] ?? 'default.jpg') ?>" 
                           alt="<?= htmlspecialchars($item['item_name']) ?>">
                      <div class="item-details">
                        <h5><?= htmlspecialchars($item['item_name']) ?></h5>
                        <div class="item-meta">
                          <span>₱<?= number_format($item['price'], 2) ?> x <?= $item['quantity'] ?></span>
                          <span class="item-total">₱<?= number_format($item['total_price'], 2) ?></span>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    
    <?php else: ?>
      <div class="not-logged-in">
        <i class="fas fa-lock"></i>
        <h2>Access Denied</h2>
        <p>You need to be logged in to view this page.</p>
        <div class="auth-actions">
          <a href="/login.php" class="btn-login">Login</a>
          <a href="/register.php" class="btn-register">Register</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Edit account info functionality
  document.getElementById('editInfoBtn').addEventListener('click', function() {
    document.querySelectorAll('.info-value').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.info-edit').forEach(el => el.style.display = 'block');
    document.getElementById('infoActions').style.display = 'flex';
    this.style.display = 'none';
  });
  
  document.getElementById('cancelEditBtn').addEventListener('click', function() {
    document.querySelectorAll('.info-value').forEach(el => el.style.display = 'block');
    document.querySelectorAll('.info-edit').forEach(el => el.style.display = 'none');
    document.getElementById('infoActions').style.display = 'none';
    document.getElementById('editInfoBtn').style.display = 'block';
  });
  
  // In a real implementation, you would add AJAX to save the changes
  document.getElementById('saveInfoBtn').addEventListener('click', function() {
    // Here you would typically send the data to the server via AJAX
    alert('Account information updated! (This is a demo - no changes were saved)');
    document.querySelectorAll('.info-value').forEach(el => el.style.display = 'block');
    document.querySelectorAll('.info-edit').forEach(el => el.style.display = 'none');
    document.getElementById('infoActions').style.display = 'none';
    document.getElementById('editInfoBtn').style.display = 'block';
    
    // Update the displayed values with the edited values
    document.getElementById('nameValue').textContent = document.getElementById('nameEdit').value;
    document.getElementById('emailValue').textContent = document.getElementById('emailEdit').value;
    document.getElementById('phoneValue').textContent = document.getElementById('phoneEdit').value;
  });
</script>
<?php include_once "footer.php"?>
</body>
</html>