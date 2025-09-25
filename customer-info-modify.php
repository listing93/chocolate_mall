<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
.form-container {
    max-width: 500px;
    margin: 40px auto;
    padding: 25px;
    border: 1px solid #ddd;
    border-radius: 10px;
    background-color: #f7f7f7;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.form-container h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}
.form-group {
    margin-bottom: 15px;
}
.form-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
    color: #444;
}
.form-group input {
    width: 100%;
    padding: 8px;
    border: 1px solid #bbb;
    border-radius: 5px;
    font-size: 14px;
}
.submit-btn {
    width: 100%;
    padding: 10px;
    background-color: #5c4033;
    border: none;
    color: white;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
}
.submit-btn:hover {
    background-color: #5c4033;
}
</style>

<div class="form-container">
    <h2>會員註冊</h2>

    <form action="customer-output.php" method="post">
        <?php
        $name = $address = $login = $password = $email = $phone = '';
        if (isset($_SESSION['customer'])) {
            $name     = $_SESSION['customer']['name']?? '';
            $address  = $_SESSION['customer']['address']?? '';
            $login    = $_SESSION['customer']['login']?? '';
            $password = $_SESSION['customer']['password']?? '';
            $email    = $_SESSION['customer']['email']?? '';
            $phone    = $_SESSION['customer']['phone']?? '';
        }
        ?>

        <div class="form-group">
            <label>姓名</label>
            <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>
        </div>

        <div class="form-group">
            <label>地址</label>
            <input type="text" name="address" value="<?= htmlspecialchars($address) ?>">
        </div>

        <div class="form-group">
            <label>登入 ID</label>
            <input type="text" name="login" value="<?= htmlspecialchars($login) ?>" required>
        </div>

        <div class="form-group">
            <label>密碼</label>
            <input type="password" name="password" value="<?= htmlspecialchars($password) ?>" required>
        </div>

        <div class="form-group">
            <label>電子郵件</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>

        <div class="form-group">
            <label>聯絡電話</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>">
        </div>

        <input class="submit-btn" type="submit" value="確定修改">
    </form>
</div>

<?php require '../footer.php'; ?>
