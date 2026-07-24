<?php ob_start(); ?>
<div class="page-header">
    <div>
        <h1>Thêm Lịch Hẹn Khám Mới</h1>
        <p style="color: var(--text-muted); margin-top: -6px;">Tạo mới phiếu hẹn khám bệnh cho bệnh nhân</p>
    </div>
    <div>
        <a class="btn secondary" href="/appointments">&larr; Quay Lại Danh Sách</a>
    </div>
</div>

<form method="post" action="/appointments/store" class="card form-card">
    <div class="form-group">
        <label for="appointment_code">Mã Lịch Hẹn (Unique Key) <span style="color: red;">*</span></label>
        <input type="text" id="appointment_code" name="appointment_code" value="<?= e($old['appointment_code'] ?? '') ?>" placeholder="Ví dụ: APT-2026-0101">
        <?php if (!empty($errors['appointment_code'])): ?>
            <p class="error"><?= e($errors['appointment_code']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="patient_name">Tên Bệnh Nhân <span style="color: red;">*</span></label>
        <input type="text" id="patient_name" name="patient_name" value="<?= e($old['patient_name'] ?? '') ?>" placeholder="Ví dụ: Tran Thi Bich">
        <?php if (!empty($errors['patient_name'])): ?>
            <p class="error"><?= e($errors['patient_name']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="patient_email">Email Bệnh Nhân</label>
        <input type="email" id="patient_email" name="patient_email" value="<?= e($old['patient_email'] ?? '') ?>" placeholder="Ví dụ: bich.tran@example.com">
        <?php if (!empty($errors['patient_email'])): ?>
            <p class="error"><?= e($errors['patient_email']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="doctor_name">Bác Sĩ Phụ Trách <span style="color: red;">*</span></label>
        <select id="doctor_name" name="doctor_name">
            <option value="Dr. Tran Duc Master" <?= ($old['doctor_name'] ?? '') === 'Dr. Tran Duc Master' ? 'selected' : '' ?>>Dr. Tran Duc Master (Tim Mạch)</option>
            <option value="Dr. Le Thi Thanh" <?= ($old['doctor_name'] ?? '') === 'Dr. Le Thi Thanh' ? 'selected' : '' ?>>Dr. Le Thi Thanh (Nội Khoa)</option>
            <option value="Dr. Pham Hoang Nam" <?= ($old['doctor_name'] ?? '') === 'Dr. Pham Hoang Nam' ? 'selected' : '' ?>>Dr. Pham Hoang Nam (Ngoại Khoa)</option>
            <option value="Dr. Nguyen Anh Tu" <?= ($old['doctor_name'] ?? '') === 'Dr. Nguyen Anh Tu' ? 'selected' : '' ?>>Dr. Nguyen Anh Tu (Nhi Khoa)</option>
        </select>
        <?php if (!empty($errors['doctor_name'])): ?>
            <p class="error"><?= e($errors['doctor_name']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="appointment_date">Thời Gian Khám <span style="color: red;">*</span></label>
        <input type="datetime-local" id="appointment_date" name="appointment_date" value="<?= e($old['appointment_date'] ?? '') ?>">
        <?php if (!empty($errors['appointment_date'])): ?>
            <p class="error"><?= e($errors['appointment_date']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="fee">Chi Phí Khám Dự Kiến (VNĐ)</label>
        <input type="number" id="fee" name="fee" step="10000" value="<?= e($old['fee'] ?? 350000) ?>">
        <?php if (!empty($errors['fee'])): ?>
            <p class="error"><?= e($errors['fee']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="status">Trạng Thái Lịch Hẹn</label>
        <select id="status" name="status">
            <option value="pending" <?= ($old['status'] ?? 'pending') === 'pending' ? 'selected' : '' ?>>Chờ khám (Pending)</option>
            <option value="confirmed" <?= ($old['status'] ?? '') === 'confirmed' ? 'selected' : '' ?>>Đã xác nhận (Confirmed)</option>
            <option value="completed" <?= ($old['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Đã hoàn thành (Completed)</option>
            <option value="cancelled" <?= ($old['status'] ?? '') === 'cancelled' ? 'selected' : '' ?>>Đã hủy (Cancelled)</option>
        </select>
        <?php if (!empty($errors['status'])): ?>
            <p class="error"><?= e($errors['status']) ?></p>
        <?php endif; ?>
    </div>

    <div style="display: flex; gap: 12px; margin-top: 12px;">
        <button type="submit" class="btn primary">Lưu Lịch Hẹn</button>
        <a href="/appointments" class="btn secondary">Hủy Bỏ</a>
    </div>
</form>
<?php
$content = ob_get_clean();
$title = 'Thêm Lịch Hẹn - Clinic App';
require __DIR__ . '/../layout.php';
