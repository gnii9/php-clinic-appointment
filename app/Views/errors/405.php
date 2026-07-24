<?php ob_start(); ?>
<div class="card" style="text-align: center; padding: 48px 24px;">
    <h1 style="font-size: 3rem; color: #d97706; margin-bottom: 8px;">405</h1>
    <h2>Phương Thức Không Được Phép (Method Not Allowed)</h2>
    <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto 24px auto;">
        Phương thức HTTP request này không được hỗ trợ cho route được chọn.
    </p>
    <a href="/" class="btn primary">Về Trang Chủ Dashboard</a>
</div>
<?php
$content = ob_get_clean();
$title = '405 Method Not Allowed';
require __DIR__ . '/../layout.php';
