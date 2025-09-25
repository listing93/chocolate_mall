<?php
session_start();

// 基本檢查
if (
    isset($_POST['id'], $_POST['count']) &&
    is_numeric($_POST['count']) &&
    $_POST['count'] > 0
) {
    $id = $_POST['id'];
    $requestedCount = (int)$_POST['count'];

    // 檢查該商品是否存在於購物車中
    if (isset($_SESSION['product'][$id])) {
        // 連接資料庫查詢該商品庫存量
        $pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'staff', 'password');
        $stmt = $pdo->prepare('SELECT amount FROM product WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if ($row) {
            $maxStock = (int)$row['amount'];

            // 數量不得超過庫存
            if ($requestedCount > $maxStock) {
                $_SESSION['product'][$id]['count'] = $maxStock;
                $_SESSION['update_message'] = '⚠️ 數量超過庫存，已自動調整為最大庫存：' . $maxStock;
            } else {
                $_SESSION['product'][$id]['count'] = $requestedCount;
                $_SESSION['update_message'] = '✅ 商品數量已更新。';
            }
        } else {
            $_SESSION['update_message'] = '❌ 商品不存在於資料庫中。';
        }
    }
} else {
    $_SESSION['update_message'] = '❌ 請輸入有效的數量。';
}

// 返回購物車頁
header('Location: cart-show.php');
exit;
?>
