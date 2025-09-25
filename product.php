<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>

<style>
/* 搜尋欄 */
form {
    text-align: center;
    margin: 30px 0;
    font-size: 18px;
}
form input[type="text"] {
    padding: 8px;
    font-size: 16px;
    width: 250px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
form input[type="submit"] {
    padding: 8px 16px;
    font-size: 16px;
    background-color: #5c4033;
    color: white;
    border: none;
    border-radius: 5px;
    margin-left: 10px;
    cursor: pointer;
}
form input[type="submit"]:hover {
    background-color: #7a5230;
}

/* 商品卡片容器 */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto 60px;
    padding: 0 20px;
}

/* 單個商品卡片 */
.product-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    overflow: hidden;
    text-align: center;
    transition: transform 0.3s ease;
}
.product-card:hover {
    transform: translateY(-5px);
}
.product-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
.product-card h3 {
    font-size: 18px;
    margin: 10px 0 5px;
}
.product-card p {
    font-size: 16px;
    color: #555;
    margin-bottom: 15px;
}
</style>

<form action="product.php" method="post">
    商品搜尋：
    <input type="text" name="keyword" placeholder="輸入商品名稱">
    <input type="submit" value="搜尋">
</form>

<hr>

<div class="products-grid">
<?php
$pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'staff', 'password');

if (isset($_REQUEST['keyword']) && $_REQUEST['keyword'] !== '') {
    $sql = $pdo->prepare('SELECT * FROM product WHERE name LIKE ?');
    $sql->execute(['%' . $_REQUEST['keyword'] . '%']);
} else {
    $sql = $pdo->query('SELECT * FROM product');
}

foreach ($sql as $row) {
    $id = htmlspecialchars($row['id']);
    $name = htmlspecialchars($row['name']);
    $price = htmlspecialchars($row['price']);
    $image = htmlspecialchars($row['image'] ?? 'images/default.png'); // 預設圖片

    echo '<div class="product-card">';
    echo '<a href="detail.php?id=' . $id . '">';
    echo '<img src="' . $image . '" alt="' . $name . '">';
    echo '<h3>' . $name . '</h3>';
    echo '<p>NT$ ' . number_format($price) . '</p>';
    echo '</a>';
    echo '</div>';
}
?>
</div>

<?php require '../footer.php'; ?>
