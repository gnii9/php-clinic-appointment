<?php ob_start(); ?>
<div class="page-header">
    <div>
        <h1>Dashboard Quản Lý Phòng Khám</h1>
        <p style="color: var(--text-muted); margin-top: -8px;">Mini Clinic Appointment Database Management System (Lab 05)</p>
    </div>
    <div>
        <a class="btn primary" href="/appointments/create">+ Đặt Lịch Hẹn Mới</a>
    </div>
</div>

<div class="grid-stats">
    <div class="stat-card">
        <div class="label">Tổng Bệnh Nhân</div>
        <div class="number"><?= e($totalPatients) ?></div>
    </div>
    <div class="stat-card">
        <div class="label">Tổng Lịch Hẹn Khám</div>
        <div class="number"><?= e($totalAppointments) ?></div>
    </div>
    <div class="stat-card">
        <div class="label">Trạng Thái Kết Nối DB</div>
        <div class="number" style="font-size: 1.3rem; color: #16a34a; margin-top: 12px;">
            PDO Connected (<?= e(strtoupper($driverUsed ?? 'mysql')) ?>)
        </div>
    </div>
</div>

<div class="card">
    <h2 style="margin-top: 0;">Kiến Trúc & Mindset Lab 05</h2>
    <ul style="line-height: 1.8; color: #334155;">
        <li><strong>Architecture Pattern:</strong> Front Controller (<code>public/index.php</code>) &rarr; Router &rarr; Controller &rarr; Repository &rarr; PDO &rarr; Views.</li>
        <li><strong>Database Security:</strong> Sử dụng Prepared Statements (<code>prepare</code> + <code>execute</code>), loại bỏ triệt để nguy cơ SQL Injection.</li>
        <li><strong>Unique Constraints:</strong> Chặn trùng email bệnh nhân (<code>unique_patient_email</code>) và trùng mã lịch hẹn (<code>unique_appointment_code</code>).</li>
        <li><strong>PRG Pattern:</strong> Post-Redirect-Get sau khi POST thành công nhằm tránh trùng lặp dữ liệu khi Refresh.</li>
        <li><strong>Whitelist Sorting:</strong> Whitelist các cột <code>sort</code> và hướng <code>direction</code> để đảm bảo an toàn truy vấn.</li>
    </ul>
</div>

<div class="card toolbar" style="justify-content: flex-start; gap: 16px;">
    <a href="/patients" class="btn primary">Quản Lý Bệnh Nhân</a>
    <a href="/appointments" class="btn primary">Quản Lý Lịch Hẹn</a>
    <a href="/health" class="btn secondary" target="_blank">Kiểm Tra Health JSON</a>
</div>
<?php
$content = ob_get_clean();
$title = 'Dashboard - Clinic App';
require __DIR__ . '/layout.php';
