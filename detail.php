<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>

<style>
.product-container {
    max-width: 800px;
    margin: 40px auto;
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    background-color: #fff8f0;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    font-size: 18px;
    line-height: 1.6;
}
.product-image {
    flex: 1 1 250px;
}
.product-image img {
    max-width: 100%;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
.product-details {
    flex: 2 1 400px;
}
.product-details p {
    margin: 12px 0;
}
select, input[type="submit"] {
    font-size: 16px;
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
}
input[type="submit"] {
    background-color: #5c4033;
    color: white;
    border: none;
    cursor: pointer;
    margin-top: 10px;
}
input[type="submit"]:hover {
    background-color: #7a5230;
}
.favorite-link {
    display: inline-block;
    margin-top: 20px;
    color: #5c4033;
    text-decoration: underline;
}
.favorite-link:hover {
    color: #a0522d;
}
</style>

<?php
$pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'staff', 'password');

// 取得商品資料與分類、供應商資訊
$sql = $pdo->prepare('
    SELECT product.*, category.cname, supplier.sname
    FROM product
    JOIN category ON product.category_id = category.id
    JOIN supplier ON product.supplier_id = supplier.id
    WHERE product.id = ?
');
$sql->execute([$_REQUEST['id']]);

foreach ($sql->fetchAll() as $row):
?>

<div class="product-container">
    <div class="product-image">
        <img src="image/<?= htmlspecialchars($row['id']) ?>.jpg" alt="<?= htmlspecialchars($row['name']) ?>">
    </div>
    <div class="product-details">
        <form action="cart-insert.php" method="post">
            <p><strong>商品編號：</strong><?= htmlspecialchars($row['id']) ?></p>
            <p><strong>商品名稱：</strong><?= htmlspecialchars($row['name']) ?></p>
            <p><strong>價格：</strong>$<?= number_format($row['price']) ?></p>
            <p><strong>類別：</strong>
                <a href="category-product.php?category_id=<?= $row['category_id'] ?>">
                    <?= htmlspecialchars($row['cname']) ?>
                </a>
            </p>
            <p><strong>供應商：</strong>
                <a href="supplier-detail.php?supplier_id=<?= $row['supplier_id'] ?>">
                    <?= htmlspecialchars($row['sname']) ?>
                </a>
            </p>
            <p><strong>數量：</strong>
                <select name="count">
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </p>
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="hidden" name="name" value="<?= htmlspecialchars($row['name']) ?>">
            <input type="hidden" name="price" value="<?= $row['price'] ?>">
            <p><input type="submit" value="放入購物車"></p>
        </form>
        <p><a class="favorite-link" href="favorite-insert.php?id=<?= $row['id'] ?>">❤️ 加入我的最愛</a></p>
    </div>
</div>

<?php endforeach; ?>

<?php require '../footer.php'; ?>
