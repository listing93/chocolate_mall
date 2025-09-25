<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
.history-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
    background-color: #fffaf5;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.05);
    font-family: Arial, sans-serif;
}
.order-block {
    margin-bottom: 40px;
    border: 1px solid #d7ccc8;
    border-radius: 10px;
    padding: 20px;
    background-color: #fefefe;
}
.order-title {
    font-size: 20px;
    margin-bottom: 10px;
    color: #5c4033;
}
.order-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
.order-table th, .order-table td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
}
.order-table th {
    background-color: #efebe9;
}
.order-total {
    text-align: right;
    font-size: 18px;
    font-weight: bold;
    margin-top: 10px;
    color: #4e342e;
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
</style>

<div class="history-container">
<?php
if (isset($_SESSION['customer'])) {
    $pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'staff', 'password');
    $sql_purchase = $pdo->prepare('SELECT * FROM purchase WHERE customer_id=? ORDER BY id DESC');
    $sql_purchase->execute([$_SESSION['customer']['id']]);
    $purchases = $sql_purchase->fetchAll();

    if (count($purchases) === 0) {
        echo '<div class="notice-box">📭 尚無任何購買紀錄。</div>';
    }

    foreach ($purchases as $row_purchase) {
        echo '<div class="order-block">';
        echo '<div class="order-title">🧾 訂單編號：' . $row_purchase['id'] . '</div>';

        $sql_detail = $pdo->prepare(
            'SELECT * FROM purchase_detail 
             JOIN product ON purchase_detail.product_id = product.id 
             WHERE purchase_id = ?'
        );
        $sql_detail->execute([$row_purchase['id']]);

        echo '<table class="order-table">';
        echo '<tr><th>商品編號</th><th>商品名稱</th><th>價格</th><th>數量</th><th>小計</th></tr>';

        $total = 0;
        foreach ($sql_detail->fetchAll() as $row_detail) {
            $subtotal = $row_detail['price'] * $row_detail['count'];
            $total += $subtotal;

            echo '<tr>';
            echo '<td>' . $row_detail['id'] . '</td>';
            echo '<td><a href="detail.php?id=' . $row_detail['id'] . '">' . htmlspecialchars($row_detail['name']) . '</a></td>';
            echo '<td>$' . number_format($row_detail['price']) . '</td>';
            echo '<td>' . $row_detail['count'] . '</td>';
            echo '<td>$' . number_format($subtotal) . '</td>';
            echo '</tr>';
        }

        echo '</table>';
        echo '<div class="order-total">合計：$' . number_format($total) . ' 元</div>';
        echo '</div>';
    }
} else {
    echo '<div class="notice-box">⚠️ 請先登入，才能查詢購買記錄。</div>';
}
?>
</div>

<?php require '../footer.php'; ?>
