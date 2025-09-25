<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>

<style>
/* 供應商卡片 - 米黃色背景 + 美化 */
.supplier-info {
    max-width: 800px;
    margin: 40px auto;
    padding: 30px;
    background-color: #fff3d9; /* 不同於商品卡片的背景 */
    border-radius: 16px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    font-size: 18px;
}
.supplier-info h2 {
    margin-bottom: 20px;
    color: #b35b00;
    font-size: 28px;
}
.supplier-info p {
    margin: 8px 0;
    color: #333;
}

/* 商品區塊 */
.product-section {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px 30px;
}

/* ✅ 將標題置中 */
.product-section h3 {
    font-size: 24px;
    margin-bottom: 30px;
    color: #5c4033;
    text-align: center; /* 加這行讓「供應商品」置中 */
}

/* 商品卡片樣式 */
.product-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 30px;
}
.product-card {
    background-color: #fffaf5;
    border: 1px solid #e0d4c8;
    border-radius: 12px;
    padding: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    transition: transform 0.2s;
    text-align: center;
}
.product-card:hover {
    transform: scale(1.02);
}
.product-card a {
    font-size: 18px;
    font-weight: bold;
    color: #5c4033;
    text-decoration: none;
}
.product-card a:hover {
    text-decoration: underline;
}
.product-card p {
    font-size: 15px;
    margin: 10px 0;
    color: #555;
}
</style>

<?php
$pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'staff', 'password');

// 供應商資訊
$sup = $pdo->prepare('SELECT * FROM supplier WHERE id = ?');
$sup->execute([$_GET['supplier_id']]);
$supplier = $sup->fetch();
?>

<div class="supplier-info">
    <h2>供應商：<?= htmlspecialchars($supplier['sname']) ?></h2>
    <p><strong>電話：</strong><?= htmlspecialchars($supplier['phone']) ?></p>
    <p><strong>地址：</strong><?= htmlspecialchars($supplier['address']) ?></p>
    <p><strong>Email：</strong><?= htmlspecialchars($supplier['email']) ?></p>
</div>

<?php
// 該供應商供應的所有商品
$sql = $pdo->prepare('
    SELECT product.*, category.cname
    FROM product
    JOIN category ON product.category_id = category.id
    WHERE product.supplier_id = ?
');
$sql->execute([$_GET['supplier_id']]);
?>

<div class="product-section">
    <h3>供應商品</h3>
    <div class="product-list">
        <?php foreach ($sql as $row): ?>
            <div class="product-card">
                <a href="detail.php?id=<?= $row['id'] ?>">
                    <?= htmlspecialchars($row['name']) ?>
                </a>
                <p>價格：$<?= number_format($row['price']) ?> 元</p>
                <p>分類：<?= htmlspecialchars($row['cname']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require '../footer.php'; ?>
