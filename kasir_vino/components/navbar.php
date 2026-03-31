<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
    <a href="/kasir_vino/index.php" class="logo">Kasir</a>
    
    <div class="navbar-menu">
        <a href="/kasir_vino/index.php">Home</a>
        <a href="/kasir_vino/user/shop.php">Produk</a>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] === 'seller'): ?>
                <a href="/kasir_vino/admin/dashboard.php"><b>Seller Panel</b></a>
            <?php else: ?>
                <a href="/kasir_vino/user/cart.php">Keranjang</a>
                <!-- <a href="/kasir_vino/user/orders.php">Pesanan</a> -->
            <?php endif; ?>
            
            <a href="/kasir_vino/function/logout_func.php" style="color: #ffcccc; margin-left:15px;">
                Logout (<?= $_SESSION['name'] ?>)
            </a>

        <?php else: ?>
            <a href="../login.php">Login</a>
            <a href="../register.php" 
               style="background: white; color: var(--ocean-blue); padding: 5px 15px; border-radius: 5px;">
               Daftar
            </a>
        <?php endif; ?>
    </div>
</nav>