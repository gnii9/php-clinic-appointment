<?php ob_start(); ?>
<div class="card" style="text-align: center; padding: 48px 24px;">
    <h1 style="font-size: 3rem; color: #dc2626; margin-bottom: 8px;">404</h1>
    <h2>Trang Không Tồn Tại (Page Not Found)</h2>
    <p style="color: var(--text-muted); max-width: 500px; margin: 0 auto 24px auto;">
        Đường dẫn bạn yêu cầu không được tìm thấy trên hệ thống máy chủ phòng khám.
    </p>
    <a href="/" class="btn primary">Về Trang Chủ Dashboard</a>
</div>
<?php
$content = ob_get_clean();
$title = '404 Not Found';
require __DIR__ . '/../layout.php';
