<?php session_start() ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AJ Graphics - Cart</title>
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/eedbcd0c96.js" crossorigin="anonymous"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <?php include_once "navbar.php"?>
  
  <section class="section-p1">
    <div class="cart-container">
      <div class="cart-header">
        <h1 class="section-header">Your Shopping Cart</h1>
      </div>

      <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
          <?=$_SESSION['success']?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          <?php unset($_SESSION['success']); ?>
        </div>
      <?php endif; ?>

      <?php $total = 0?>
      <?php if(isset($_SESSION['cart_items']) && $_SESSION['cart_items']['count'] > 0): ?>
        <div class="cart-items-container">
          <?php foreach($_SESSION['cart_items']['items'] as $index => $item): ?>
            <?php $total += $item['price'] * $item['qty']?>
            <div class="cart-item" data-item-id="<?= $index ?>">
              <div class="item-image">
                <img src="/uploads/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['item_name']) ?>">
              </div>
              <div class="item-details">
                <h3><?= htmlspecialchars($item['item_name']) ?></h3>
                <div class="item-meta">
                  <span class="item-quantity">Qty: <?= $item['qty'] ?></span>
                  <span class="item-price">₱<?= number_format($item['price'], 2) ?> each</span>
                </div>
                <div class="item-actions">
                  <button class="btn-quantity minus" data-item-id="<?= $index ?>"><i class="fas fa-minus"></i></button>
                  <span class="quantity-display"><?= $item['qty'] ?></span>
                  <button class="btn-quantity plus" data-item-id="<?= $index ?>"><i class="fas fa-plus"></i></button>
                  <button class="btn-remove" data-item-id="<?= $index ?>"><i class="fas fa-trash"></i> Remove</button>
                </div>
              </div>
              <div class="item-total">
                <span class="item-total-amount">₱<?= number_format($item['qty'] * $item['price'], 2) ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="cart-summary">
          <div class="summary-details">
            <div class="summary-row">
              <span>Subtotal</span>
              <span class="summary-subtotal">₱<?= number_format($total, 2) ?></span>
            </div>
            <div class="summary-row">
              <span>Shipping</span>
              <span>Calculated at checkout</span>
            </div>
            <div class="summary-row total">
              <span>Total</span>
              <span class="total-amount">₱<?= number_format($total, 2) ?></span>
            </div>
          </div>
          <div class="summary-actions">
            <a href="select_category.php" class="btn-continue">
              <i class="fas fa-arrow-left"></i> Continue Shopping
            </a>
            <form action="order.php" method="POST">
              <button type="submit" class="btn-checkout">
                Proceed to Checkout <i class="fas fa-arrow-right"></i>
              </button>
            </form>
          </div>
        </div>

      <?php else: ?>
        <div class="empty-cart">
          <div class="empty-icon">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <h2>Your cart is empty</h2>
          <p>Looks like you haven't added any items to your cart yet</p>
          <a href="select_category.php" class="btn-primary">
            <i class="fas fa-store"></i> Continue Shopping
          </a>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Quantity adjustment buttons
      document.querySelectorAll('.btn-quantity').forEach(button => {
        button.addEventListener('click', function() {
          const itemId = this.getAttribute('data-item-id');
          const isPlus = this.classList.contains('plus');
          const quantityDisplay = this.closest('.item-actions').querySelector('.quantity-display');
          let quantity = parseInt(quantityDisplay.textContent);
          
          if (isPlus) {
            quantity++;
          } else {
            if (quantity > 1) {
              quantity--;
            }
          }
          
          // Update quantity via AJAX
          updateCartItem(itemId, quantity);
        });
      });
      
      // Remove button
      document.querySelectorAll('.btn-remove').forEach(button => {
        button.addEventListener('click', function() {
          const itemId = this.getAttribute('data-item-id');
          const cartItem = this.closest('.cart-item');
          
          if (confirm('Are you sure you want to remove this item from your cart?')) {
            removeCartItem(itemId, cartItem);
          }
        });
      });
      
      function updateCartItem(itemId, newQuantity) {
        fetch('update_cart.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `item_id=${itemId}&quantity=${newQuantity}`
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Update the quantity display
            const quantityDisplay = document.querySelector(`.cart-item[data-item-id="${itemId}"] .quantity-display`);
            quantityDisplay.textContent = newQuantity;
            
            // Update the item total
            const price = parseFloat(data.item.price);
            const itemTotal = document.querySelector(`.cart-item[data-item-id="${itemId}"] .item-total-amount`);
            itemTotal.textContent = `₱${(price * newQuantity).toFixed(2)}`;
            
            // Update the cart summary
            document.querySelector('.summary-subtotal').textContent = `₱${data.subtotal.toFixed(2)}`;
            document.querySelector('.total-amount').textContent = `₱${data.subtotal.toFixed(2)}`;
            
            // Update the item-meta quantity (if exists)
            const itemMetaQty = document.querySelector(`.cart-item[data-item-id="${itemId}"] .item-quantity`);
            if (itemMetaQty) {
              itemMetaQty.textContent = `Qty: ${newQuantity}`;
            }
          } else {
            alert('Failed to update cart: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('An error occurred while updating the cart');
        });
      }
      
      function removeCartItem(itemId, cartItemElement) {
        fetch('remove_cart.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `item_id=${itemId}`
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Remove the item from the DOM
            cartItemElement.remove();
            
            if (data.cart_count === 0) {
              // If cart is empty, reload the page to show empty cart message
              location.reload();
            } else {
              // Update the cart summary
              document.querySelector('.summary-subtotal').textContent = `₱${data.subtotal.toFixed(2)}`;
              document.querySelector('.total-amount').textContent = `₱${data.subtotal.toFixed(2)}`;
            }
          } else {
            alert('Failed to remove item: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('An error occurred while removing the item');
        });
      }
    });
  </script>
  <?php include_once "footer.php"?>
</body>
</html>