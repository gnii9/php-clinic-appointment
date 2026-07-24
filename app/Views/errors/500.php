<?php ob_start(); ?>
<div class="card" style="text-align: center; padding: 48px 24px;">
    <h1 style="font-size: 3rem; color: #dc2626; margin-bottom: 8px;">500</h1>
    <h2>Đã Xảy Ra Lỗi Máy Chủ (Server Error)</h2>
    <p style="color: var(--text-muted); max-width: 520px; margin: 0 auto 24px auto;">
        Rất tiếc, hệ thống không thể xử lý yêu cầu lúc này. Lỗi kỹ thuật đã được ghi nhận vào file log hệ thống an toàn.
    </p>
    <a href="/" class="btn primary">Quay Lại Dashboard</a>
</div>
<?php
$content = ob_get_clean();
$title = '500 Server Error';
require __DIR__ . '/../layout.php';
