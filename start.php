<?php require '../header.php'; ?>

<style>
.entry-container {
    max-width: 400px;
    margin: 100px auto;
    padding: 40px;
    background-color: #fffaf5;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-align: center;
    font-size: 18px;
}
.entry-title {
    font-size: 24px;
    margin-bottom: 30px;
    color: #5c4033;
    font-weight: bold;
}
.entry-btn {
    display: inline-block;
    padding: 12px 30px;
    margin: 15px;
    font-size: 18px;
    background-color: #5c4033;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s;
}
.entry-btn:hover {
    background-color: #7a5230;
}
</style>

<div class="entry-container">
    <div class="entry-title">請選擇登入身份</div>
    <form action="index.php" method="post">
        <input type="submit" class="entry-btn" value="會員入口">
    </form>
    <form action="index.php" method="post">
        <input type="submit" class="entry-btn" value="管理員入口">
    </form>
</div>

<?php require '../footer.php'; ?>
