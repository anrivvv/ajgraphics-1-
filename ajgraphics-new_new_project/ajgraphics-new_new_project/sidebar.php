<!-- sidebar.php -->
<style>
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
    
    .sidebar .sidebar-header {
    background-color: transparent !important;
    border-bottom: none !important;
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
    
    .footer-links {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .footer-link {
        color: #6e707e;
        padding: 0.5rem;
        border-radius: 0.35rem;
        display: flex;
        align-items: center;
        transition: all 0.2s;
    }
    
    .footer-link:hover {
        background-color: rgba(50, 205, 50, 0.1);
        color: var(--primary-color);
        text-decoration: none;
    }
    
    .footer-link i {
        margin-right: 0.5rem;
        font-size: 1rem;
    }
    
    @media (max-width: 768px) {
        .sidebar {
            width: 0;
            overflow: hidden;
        }
        
        .sidebar.active {
            width: var(--sidebar-width);
        }
    }
</style>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="home.php">
            <img src="images/Logo.png" alt="Logo" class="imglogo" />
        </a>
    </div>
    
    <div class="sidebar-menu pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="admin_dashboard.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="manage_orders.php">
                    <i class="bi bi-cart-check"></i> Manage Orders
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="manage_items.php">
                    <i class="bi bi-box-seam"></i> Manage Items
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="manage_users.php">
                    <i class="bi bi-people"></i> Manage Users
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="transaction_form.php">
                    <i class="bi bi-credit-card"></i> Transactions
                </a>
            </li>
        </ul>
    </div>
    
    <div class="sidebar-footer">
        <div class="footer-links">
            <a class="footer-link" href="home.php">
                <i class="bi bi-arrow-left"></i> Back to Site
            </a>
            <a class="footer-link" href="logout.inc.php">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</div>