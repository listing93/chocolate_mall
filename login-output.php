<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
unset($_SESSION['customer']);

$pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'staff', 'password');
$sql = $pdo->prepare('SELECT * FROM customer WHERE login=? AND password=?');
$sql->execute([$_REQUEST['login'], $_REQUEST['password']]);

foreach ($sql->fetchAll() as $row) {
    $_SESSION['customer'] = [
        'id'       => $row['id'],
        'name'     => $row['name'],
        'address'  => $row['address'],
        'login'    => $row['login'],
        'password' => $row['password'],
        'email'    => $row['email'],
        'phone'    => $row['phone']
    ];
}
?>

<style>
.message-box {
    max-width: 400px;
    margin: 80px auto;
    padding: 30px;
    background-color: #f0fff0;
    border: 1px solid #ccc;
    border-radius: 8px;
    text-align: center;
    font-size: 18px;
}
</style>

<div class="message-box">
<?php
if (isset($_SESSION['customer'])) {
    echo '親愛的 ', htmlspecialchars($_SESSION['customer']['name']), '，歡迎光臨！';
    echo '<br>系統將於 3 秒後導向商品頁...';
    header('Refresh: 3; url=product.php'); // ✅ 自動跳轉
} else {
    echo '登入 ID 或密碼有誤。';
    echo '<br><a href="login-input.php">回登入頁</a>';
}
?>
</div>

<?php require '../footer.php'; ?>
