<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
.message-box {
    max-width: 400px;
    margin: 80px auto;
    padding: 30px;
    background-color: #f0f8ff;
    border: 1px solid #ccc;
    border-radius: 8px;
    text-align: center;
    font-size: 18px;
}
</style>

<div class="message-box">
<?php
if (isset($_SESSION['customer'])) {
    unset($_SESSION['customer']);
    echo '您已成功登出。系統將自動跳轉至登入頁面...';
    header('Refresh: 3; url=login-input.php'); // ✅ 3秒後自動導向登入
} else {
    echo '您目前尚未登入。系統將返回登入頁...';
    header('Refresh: 3; url=login-input.php');
}
?>
</div>

<?php require '../footer.php'; ?>
