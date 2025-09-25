<?php require '../header.php'; ?>
<?php require 'menu.php'; ?>

<style>
.logout-box {
    max-width: 400px;
    margin: 60px auto;
    padding: 30px;
    background-color: #f8f8f8;
    border: 1px solid #ccc;
    border-radius: 8px;
    text-align: center;
}
.logout-box p {
    font-size: 18px;
    margin-bottom: 20px;
}
.logout-btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #d9534f;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
}
.logout-btn:hover {
    background-color: #c9302c;
}
</style>

<div class="logout-box">
    <p>確定要登出系統嗎？</p>
    <a href="logout-output.php" class="logout-btn">確定登出</a>
</div>

<?php require '../footer.php'; ?>

