<?php require '../header.php'; ?> 
<?php require 'menu.php'; ?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
.checkout-container {
    max-width: 800px;
    margin: 40px auto;
    padding: 30px;
    background-color: #fffaf5;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.06);
    font-size: 18px;
    color: #333;
}
.notice-box {
    max-width: 600px;
    margin: 60px auto;
    background-color: #ffecec;
    border: 1px solid #ef9a9a;
    color: #c62828;
    font-size: 18px;
    padding: 30px;
    text-align: center;
    border-radius: 10px;
}
.order-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.order-table th, .order-table td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
}
.order-table th {
    background-color: #f3e5f5;
}
.total-amount {
    text-align: right;
    font-size: 20px;
    font-weight: bold;
    margin-top: 20px;
    color: #4e342e;
}
.success-msg {
    color: green;
    text-align: center;
    font-size: 20px;
    margin-bottom: 20px;
}
.error-msg {
    color: red;
    text-align: center;
    font-size: 20px;
    margin-bottom: 20px;
}
</style>

<?php
if (!isset($_SESSION['customer'])) {
    echo '<div class="notice-box">⚠️ 請先登入才能完成結帳。</div>';
    require '../footer.php';
    exit;
}

if (!isset($_SESSION['product']) || !is_array($_SESSION['product']) || count($_SESSION['product']) === 0) {
    echo '<div class="notice-box">🛒 尚未選擇要結帳的商品，請返回購物車重新選擇。</div>';
    require '../footer.php';
    exit;
}

$pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'staff', 'password');

// 建立新的訂單編號
$purchase_id = 1;
foreach ($pdo->query('SELECT MAX(id) FROM purchase') as $row) {
    $purchase_id = $row['MAX(id)'] + 1;
}

// 建立訂單主資料
$sql = $pdo->prepare('INSERT INTO purchase VALUES (?, ?)');
?>

<div class="checkout-container">
<?php
if ($sql->execute([$purchase_id, $_SESSION['customer']['id']])) {
    echo '<div class="success-msg">✅ 已完成訂購，感謝您的惠顧！</div>';

    echo '<table class="order-table">';
    echo '<tr><th>商品名稱</th><th>單價</th><th>數量</th><th>小計</th></tr>';

    $total = 0;

    foreach ($_SESSION['product'] as $product_id => $product) {
        $count = $product['count'];
        $subtotal = $product['price'] * $count;
        $total += $subtotal;

        // 確認庫存是否足夠
        $stock_check = $pdo->prepare('SELECT amount FROM product WHERE id = ?');
        $stock_check->execute([$product_id]);
        $stock = $stock_check->fetchColumn();

        if ($stock < $count) {
            echo '<div class="error-msg">❌ 商品「' . htmlspecialchars($product['name']) . '」的庫存不足，訂單取消。</div>';
            require '../footer.php';
            exit;
        }

        // 寫入明細
        $stmt = $pdo->prepare('INSERT INTO purchase_detail VALUES (?, ?, ?)');
        $stmt->execute([$purchase_id, $product_id, $count]);

        // 扣除庫存
        $stmt = $pdo->prepare('UPDATE product SET amount = amount - ? WHERE id = ?');
        $stmt->execute([$count, $product_id]);

        // 更新銷量
        $stmt = $pdo->prepare('UPDATE product SET sold = sold + ? WHERE id = ?');
        $stmt->execute([$count, $product_id]);

        // 顯示訂單項目
        echo '<tr>';
        echo '<td>' . htmlspecialchars($product['name']) . '</td>';
        echo '<td>$' . number_format($product['price']) . '</td>';
        echo '<td>' . $count . '</td>';
        echo '<td>$' . number_format($subtotal) . '</td>';
        echo '</tr>';
    }

    echo '</table>';
    echo '<div class="total-amount">總金額：$' . number_format($total) . ' 元</div>';

    // 清空購物車
    unset($_SESSION['product']);

} else {
    echo '<div class="error-msg">❌ 結帳過程發生錯誤，請稍後再試。</div>';
}
?>
</div>

<?php require '../footer.php'; ?>
