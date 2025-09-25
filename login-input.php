<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>

<div class="form-container">
    <h2>會員登入</h2>
    <form action="login-output.php" method="post">
        <div class="form-group">
            <label>登入 ID</label>
            <input type="text" name="login" required>
        </div>

        <div class="form-group">
            <label>密碼</label>
            <input type="password" name="password" required>
        </div>

        <input class="submit-btn" type="submit" value="登入">
    </form>
</div>

<?php require '../footer.php'; ?>
