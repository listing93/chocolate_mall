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
.user-info p {
    margin: 8px 0;
    font-size: 17px;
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
.confirm-msg {
    text-align: center;
    font-size: 18px;
    margin-top: 30px;
}
.button-row {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 20px;
}
.confirm-btn, .back-btn {
    padding: 10px 20px;
    font-size: 16px;
    text-decoration: none;
    border-radius: 8px;
    transition: background-color 0.3s;
}
.confirm-btn {
    background-color: #5c4033;
    color: white;
}
.confirm-btn:hover {
    background-color: #7a5230;
}
.back-btn {
    background-color: #d7ccc8;
    color: #4e342e;
    border: 1px solid #bcaaa4;
}
.back-btn:hover {
    background-color: #c8b7b0;
}
.total-amount {
    text-align: right;
    font-size: 20px;
    font-weight: bold;
    margin-top: 20px;
    color: #4e342e;
}
hr {
    margin: 30px 0;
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
    background-color: #efebe9;
}
</style>

<?php
if (!isset($_SESSION['customer'])) {
    echo '<div class="notice-box">⚠️ 請先登入再開始結帳。</div>';
} elseif (empty($_SESSION['product'])) {
    echo '<div class="notice-box">🛒 您尚未選擇要結帳的商品。</div>';
} else {
    echo '<div class="checkout-container">';
    echo '<h2>🧾 訂單確認</h2>';
    echo '<div class="user-info">';
    echo '<p><strong>姓名：</strong>' . htmlspecialchars($_SESSION['customer']['name']) . '</p>';
    echo '<p><strong>地址：</strong>' . htmlspecialchars($_SESSION['customer']['address']) . '</p>';
    echo '<p><strong>電話：</strong>' . htmlspecialchars($_SESSION['customer']['phone']) . '</p>';
    echo '<p><strong>Email：</strong>' . htmlspecialchars($_SESSION['customer']['email']) . '</p>';
    echo '</div>';

    echo '<hr>';

    echo '<table class="order-table">';
    echo '<tr><th>商品名稱</th><th>單價</th><th>數量</th><th>小計</th></tr>';

    $total = 0;
    foreach ($_SESSION['product'] as $product) {
        $subtotal = $product['price'] * $product['count'];
        $total += $subtotal;

        echo '<tr>';
        echo '<td>' . htmlspecialchars($product['name']) . '</td>';
        echo '<td>$' . number_format($product['price']) . '</td>';
        echo '<td>' . $product['count'] . '</td>';
        echo '<td>$' . number_format($subtotal) . '</td>';
        echo '</tr>';
    }

    echo '</table>';

    echo '<div class="total-amount">總金額：$' . number_format($total) . ' 元</div>';
    echo '<div class="confirm-msg">請確認以上資訊無誤後，點選下方按鈕完成結帳</div>';

    echo '<div class="button-row">';
    echo '<a class="back-btn" href="cart-show.php">← 返回購物車</a>';
    echo '<a class="confirm-btn" href="purchase-output.php">✅ 確定購買</a>';
    echo '</div>';

    echo '</div>';
}
?>

<?php require '../footer.php'; ?>
