<?php
session_start();
if (!isset($_SESSION['customer'])) {
    echo '請先登入';
    exit;
}

$pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'staff', 'password');

// 刪除這位會員所有 favorite 記錄
$sql = $pdo->prepare('DELETE FROM favorite WHERE customer_id = ?');
$sql->execute([$_SESSION['customer']['id']]);

// 導回我的最愛頁面（你原本的 favorite 頁）
header('Location: product.php');
exit;
?>
