<!-- Bottom Menu -->
<div class="bottom-menu">
    <a href="home.php" class="menu-item">🏠<br>หน้าหลัก</a>
    <a href="report_problem.php" class="menu-item">📝<br>รายงานปัญหา</a>
    <a href="select_chat.php" class="menu-item">💬<br>ขอคำปรึกษา</a>
</div>

<style>
.bottom-menu {
    position: fixed;
    bottom: 0;
    width: 100%;
    background: white;
    display: flex;
    justify-content: space-around;
    padding: 10px 0;
    border-top: 1px solid #ddd;
    z-index: 100;
}
.menu-item {
    text-align: center;
    font-size: 14px;
    color: #666;
    text-decoration: none;
}
.menu-item:hover {
    color: #000;
}
</style>
