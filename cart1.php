<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
.cart-table {
    width: 90%;
    margin: 40px auto;
    border-collapse: collapse;
    font-size: 16px;
    box-shadow: 0 0 12px rgba(0, 0, 0, 0.05);
    border-radius: 10px;
    overflow: hidden;
}
.cart-table th {
    background-color: #5c4033;
    color: white;
    padding: 14px;
    text-align: center;
}
.cart-table td {
    background-color: #fffaf5;
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #e0d4c8;
}
.cart-table tr:nth-child(even) td {
    background-color: #fdf6f1;
}
.cart-table tr:hover td {
    background-color: #f2e9e3;
}
.cart-table tfoot td {
    font-weight: bold;
    background-color: #f3ede6;
}

.delete-btn {
    padding: 6px 12px;
    background-color: #c62828;
    color: white;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
}
.delete-btn:hover {
    background-color: #b71c1c;
}
.empty-cart {
    text-align: center;
    font-size: 18px;
    margin: 60px;
    color: #888;
}
.checkout-btn {
    display: inline-block;
    padding: 12px 24px;
    background-color: #5c4033;
    color: white;
    font-size: 16px;
    border-radius: 8px;
    text-decoration: none;
    transition: background-color 0.3s;
}
.checkout-btn:hover {
    background-color: #7a5230;
}

</style>

<?php
if (!empty($_SESSION['product'])) {
    echo '<table class="cart-table">';
    echo '<tr><th>商品編號</th><th>商品名稱</th><th>價格</th><th>數量</th><th>小計</th><th>操作</th></tr>';

    $total = 0;
    foreach ($_SESSION['product'] as $id => $product) {
        $price = number_format($product['price']);
        $count = $product['count'];
        $subtotal = $product['price'] * $count;
        $total += $subtotal;

        echo '<tr>';
        echo '<td>', htmlspecialchars($id), '</td>';
        echo '<td><a href="detail.php?id=', $id, '">', htmlspecialchars($product['name']), '</a></td>';
        echo '<td>$', $price, '</td>';
        echo '<td>', $count, '</td>';
        echo '<td>$', number_format($subtotal), '</td>';
        echo '<td><a class="delete-btn" href="cart-delete.php?id=', $id, '">刪除</a></td>';
        echo '</tr>';
    }

    echo '<tfoot><tr>';
    echo '<td colspan="4" style="text-align: right;">合計：</td>';
    echo '<td>$', number_format($total), '</td>';
    echo '<td></td>';
    echo '</tr></tfoot>';
    echo '</table>';
} else {
    echo '<div class="empty-cart">🛒 購物車內沒有商品。</div>';
}
?>
