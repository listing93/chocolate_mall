<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php
if (!isset($_SESSION['customer'])) {
    echo '<p>請先 <a href="login-input.php">登入</a> 才能查看會員資訊。</p>';
    require '../footer.php';
    exit();
}

$customer = $_SESSION['customer'];
?>

<style>
.info-container {
    max-width: 500px;
    margin: 40px auto;
    padding: 25px;
    border: 1px solid #ccc;
    border-radius: 10px;
    background-color: #fdfdfd;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.info-container h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}
.info-table {
    width: 100%;
    border-collapse: collapse;
}
.info-table td {
    padding: 10px;
    border-bottom: 1px solid #eee;
    color: #444;
}
.modify-btn {
    margin-top: 20px;
    display: block;
    width: 100%;
    padding: 10px;
    text-align: center;
    background-color: #5c4033;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
.modify-btn:hover {
    background-color: #5c4033;
}
</style>

<div class="info-container">
    <h2>會員中心</h2>
    <table class="info-table">
        <tr><td>姓名</td><td><?= htmlspecialchars($customer['name']) ?></td></tr>
        <tr><td>地址</td><td><?= htmlspecialchars($customer['address']) ?></td></tr>
        <tr><td>登入 ID</td><td><?= htmlspecialchars($customer['login']) ?></td></tr>
        <tr><td>電子郵件</td><td><?= htmlspecialchars($customer['email']) ?></td></tr>
        <tr><td>聯絡電話</td><td><?= htmlspecialchars($customer['phone']) ?></td></tr>
    </table>

    <a class="modify-btn" href="customer-info-modify.php">修改會員資料</a>
</div>

<?php require '../footer.php'; ?>
