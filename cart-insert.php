<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
.success-box {
    max-width: 700px;
    margin: 40px auto;
    padding: 30px;
    background-color: #e8f5e9;
    border: 1px solid #a5d6a7;
    color: #2e7d32;
    font-size: 18px;
    text-align: center;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.success-box strong {
    font-size: 20px;
    color: #1b5e20;
}
.success-box .count {
    font-weight: bold;
    color: #388e3c;
}
hr {
    margin: 40px auto;
    width: 90%;
}
</style>

<?php
// 檢查資料是否齊全
if (!isset($_REQUEST['id'], $_REQUEST['name'], $_REQUEST['price'], $_REQUEST['count'])) {
    echo '<div class="success-box" style="background-color: #ffebee; border-color: #e57373; color: #c62828;">';
    echo '⚠️ 加入購物車失敗，缺少必要的商品資訊！';
    echo '</div>';
    require '../footer.php';
    exit;
}

$id = $_REQUEST['id'];
$name = $_REQUEST['name'];
$price = $_REQUEST['price'];
$countAdd = $_REQUEST['count'];

if (!isset($_SESSION['product'])) {
    $_SESSION['product'] = [];
}

$currentCount = 0;
if (isset($_SESSION['product'][$id])) {
    $currentCount = $_SESSION['product'][$id]['count'];
}

$_SESSION['product'][$id] = [
    'name' => $name,
    'price' => $price,
    'count' => $currentCount + $countAdd
];

// ✅ 成功提示
echo '<div class="success-box">';
echo '✅ 已成功將 <strong>', htmlspecialchars($name), '</strong> 加入購物車！<br>';
echo '目前數量：<span class="count">', $_SESSION['product'][$id]['count'], '</span> 件';
echo '</div>';

// 分隔線
echo '<hr>';

// 載入購物車內容
require 'cart.php';
?>

<?php require '../footer.php'; ?>
