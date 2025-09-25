<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>

<style>
.category-title {
    text-align: center;
    font-size: 28px;
    margin: 40px 0 20px;
    color: #5c4033;
}

.product-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 30px;
    padding: 0 40px 60px;
}

.product-card {
    background-color: #fffaf5;
    border: 1px solid #e0d4c8;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    padding: 16px;
    transition: transform 0.2s;
    text-align: center;
}
.product-card:hover {
    transform: scale(1.03);
}
.product-card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 12px;
}
.product-card a {
    font-size: 18px;
    font-weight: bold;
    color: #5c4033;
    text-decoration: none;
    display: block;
    margin-bottom: 10px;
}
.product-card a:hover {
    text-decoration: underline;
}
.product-card p {
    margin: 8px 0;
    font-size: 15px;
    color: #444;
}
</style>

<?php
$pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'staff', 'password');

// 顯示類別名稱
$csql = $pdo->prepare('SELECT cname FROM category WHERE id = ?');
$csql->execute([$_GET['category_id']]);
$cname = $csql->fetchColumn();

echo '<h2 class="category-title">類別：' . htmlspecialchars($cname) . '</h2>';

// 查出該類別下所有商品
$sql = $pdo->prepare('
    SELECT product.*, supplier.sname
    FROM product
    JOIN supplier ON product.supplier_id = supplier.id
    WHERE product.category_id = ?
');
$sql->execute([$_GET['category_id']]);

echo '<div class="product-list">';
foreach ($sql as $row) {
    $imgPath = 'image/' . $row['id'] . '.jpg';
    echo '<div class="product-card">';
    
    // 顯示商品圖片
    if (file_exists($imgPath)) {
        echo '<img src="' . $imgPath . '" alt="' . htmlspecialchars($row['name']) . '">';
    } else {
        echo '<img src="image/default.jpg" alt="預設圖片">'; // 若無圖片則顯示預設圖
    }

    // 商品名稱連結到詳情頁
    echo '<a href="detail.php?id=' . $row['id'] . '">'
        . htmlspecialchars($row['name']) . '</a>';
    
    echo '<p>價格：$' . number_format($row['price']) . '</p>';
    echo '<p>供應商：' . htmlspecialchars($row['sname']) . '</p>';
    echo '</div>';
}
echo '</div>';
?>

<?php require '../footer.php'; ?>
