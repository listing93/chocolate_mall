<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
.message-box {
    max-width: 700px;
    margin: 40px auto;
    padding: 24px;
    background-color: #ffebee;
    border: 1px solid #ef9a9a;
    color: #c62828;
    font-size: 18px;
    text-align: center;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.message-box strong {
    color: #b71c1c;
}
hr {
    margin: 40px auto;
    width: 90%;
}
</style>

<?php
// 安全檢查是否有該 id
$id = $_REQUEST['id'] ?? null;

if (isset($_SESSION['product'][$id])) {
    $deletedName = $_SESSION['product'][$id]['name'];
    unset($_SESSION['product'][$id]);

    echo '<div class="message-box">';
    echo '🗑️ 商品 <strong>' . htmlspecialchars($deletedName) . '</strong> 已從購物車移除。';
    echo '</div>';
} else {
    echo '<div class="message-box">';
    echo '⚠️ 無法找到指定的商品，可能已被移除或不存在。';
    echo '</div>';
}

echo '<hr>';
require 'cart.php';
?>

<?php require '../footer.php'; ?>
