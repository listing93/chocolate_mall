<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>

<style>
.message-box {
    max-width: 800px;
    margin: 40px auto;
    padding: 30px;
    border-radius: 12px;
    font-size: 18px;
    text-align: center;
    box-shadow: 0 0 10px rgba(0,0,0,0.05);
}
.success {
    background-color: #e7f9e7;
    color: #2e7d32;
    border: 1px solid #a5d6a7;
}
.error {
    background-color: #ffecec;
    color: #c62828;
    border: 1px solid #ef9a9a;
}
hr {
    margin: 40px 0;
}
</style>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['customer'])) {
    $pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'staff', 'password');
    $sql = $pdo->prepare('INSERT INTO favorite VALUES (?, ?)');
    $sql->execute([$_SESSION['customer']['id'], $_REQUEST['id']]);
    
    echo '<div class="message-box success">';
    echo '✅ 商品已成功加入「我的最愛」。';
    echo '</div>';
    
    echo '<hr>';
    require 'favorite.php';
} else {
    echo '<div class="message-box error">';
    echo '⚠️ 請先登入才能將商品加入「我的最愛」。';
    echo '</div>';
}
?>

<?php require '../footer.php'; ?>
