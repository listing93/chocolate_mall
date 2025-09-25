<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
.clear-btn {
    display: inline-block;
    margin: 20px auto 30px;
    padding: 10px 20px;
    background-color: #a0522d;
    color: white;
    font-size: 16px;
    text-decoration: none;
    border-radius: 8px;
    transition: background-color 0.3s;
}
.clear-btn:hover {
    background-color: #7b3f1d;
}

/* 美化我的最愛表格 */
.fav-table {
    width: 90%;
    margin: 30px auto;
    border-collapse: collapse;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 0 12px rgba(0, 0, 0, 0.06);
    font-size: 16px;
}

.fav-table th {
    background-color: #5c4033;
    color: white;
    padding: 14px;
    text-align: center;
    font-weight: bold;
}

.fav-table td {
    padding: 14px;
    text-align: center;
    border-bottom: 1px solid #eee;
    background-color: #fffaf5;
}

.fav-table tr:nth-child(even) td {
    background-color: #fdf6f1;
}

.fav-table tr:hover td {
    background-color: #f2e9e3;
}

/* 刪除按鈕樣式 */
.delete-btn {
    padding: 6px 12px;
    background-color: #c62828;
    color: white;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    transition: background-color 0.3s;
}
.delete-btn:hover {
    background-color: #b71c1c;
}

/* 提示框（未登入） */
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

<?php
if (isset($_SESSION['customer'])) {
    echo '<div style="text-align: center;">';
    echo '<a href="favorite-clear.php" class="clear-btn" onclick="return confirm(\'確定要清除所有最愛商品嗎？\')">🗑️ 一鍵清除所有最愛</a>';
    echo '</div>';

    echo '<table class="fav-table">';
    echo '<tr><th>商品編號</th><th>商品名稱</th><th>價格</th><th>操作</th></tr>';

    $pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'staff', 'password');
    $sql = $pdo->prepare(
        'SELECT * FROM favorite 
         JOIN product ON favorite.product_id = product.id 
         WHERE customer_id = ?'
    );
    $sql->execute([$_SESSION['customer']['id']]);

    foreach ($sql->fetchAll() as $row) {
        $id = $row['id'];
        echo '<tr>';
        echo '<td>', htmlspecialchars($id), '</td>';
        echo '<td><a href="detail.php?id=', $id, '">', htmlspecialchars($row['name']), '</a></td>';
        echo '<td>$', number_format($row['price']), '</td>';
        echo '<td><a class="delete-btn" href="favorite-delete.php?id=', $id, '">刪除</a></td>';
        echo '</tr>';
    }

    echo '</table>';
} else {
    echo '<div class="notice-box">⚠️ 請先登入，才能顯示「我的最愛」。</div>';
}
?>
