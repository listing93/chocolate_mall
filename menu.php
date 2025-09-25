<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
/* 巧克力主圖 */
.banner-container {
    position: relative;
}
.banner {
    width: 100%;
    height: auto;
    display: block;
    margin-bottom: 10px;
}

/* 管理員登入按鈕 */
.admin-btn {
    position: absolute;
    top: 15px;
    right: 20px;
    padding: 8px 16px;
    background-color: #a98b73;
    color: white;
    font-size: 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    transition: background-color 0.3s;
}
.admin-btn:hover {
    background-color: #a98b73;
}

/* 導覽列樣式 */
nav {
    background-color: #5c4033;
    padding: 10px 0;
    text-align: center;
    margin-bottom: 10px;
}
nav a {
    color: #fff;
    text-decoration: none;
    margin: 0 15px;
    font-weight: bold;
    font-size: 20px;
    padding: 6px 12px;
    border-radius: 5px;
    transition: background-color 0.3s;
}
nav a:hover {
    background-color: #7a5230;
}
/* 左上角：會員歡迎詞 */
.welcome-msg {
    position: absolute;
    top: 15px;
    left: 20px;
    font-weight: bold;
    font-size: 16px;
    color: #ffffff; /* 白色文字 */
}
</style>

<!-- 主圖與右上角按鈕、左上角歡迎詞 -->
<div class="banner-container">
    <img src="image/banner.png" alt="巧克力超市" class="banner">

    <?php if (isset($_SESSION['customer'])): ?>
        <div class="welcome-msg">
            <?php echo htmlspecialchars($_SESSION['customer']['name']); ?> 你好！
        </div>
    <?php else: ?>
        <a class="admin-btn" href="admin-login.php">管理員登入</a>
    <?php endif; ?>
</div>

<!-- 導覽列 -->
<nav>
    <a href="product.php">商品</a>
    <a href="favorite-show.php">我的最愛</a>
    <a href="history.php">購買記錄</a>
    <a href="cart-show.php">購物車</a>
    <a href="purchase-input.php">結帳</a>

    <?php if (isset($_SESSION['customer'])): ?>
        <a href="customer-information.php">會員中心</a>
        <a href="logout-input.php">登出</a>
    <?php else: ?>
        <a href="login-input.php">登入</a>
        <a href="customer-input.php">註冊</a>
    <?php endif; ?>
</nav>
