<?php ob_start(); ?>
<div class="page-header">
    <div>
        <h1>Chỉnh Sửa Bệnh Nhân #<?= e($id) ?></h1>
        <p style="color: var(--text-muted); margin-top: -6px;">Cập nhật thông tin chi tiết của bệnh nhân</p>
    </div>
    <div>
        <a class="btn secondary" href="/patients">&larr; Quay Lại Danh Sách</a>
    </div>
</div>

<form method="post" action="/patients/update" class="card form-card">
    <input type="hidden" name="id" value="<?= e($id) ?>">

    <div class="form-group">
        <label for="name">Họ và Tên bệnh nhân <span style="color: red;">*</span></label>
        <input type="text" id="name" name="name" value="<?= e($old['name'] ?? '') ?>" placeholder="Ví dụ: Nguyen Van An">
        <?php if (!empty($errors['name'])): ?>
            <p class="error"><?= e($errors['name']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="email">Email liên hệ (Unique Key) <span style="color: red;">*</span></label>
        <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" placeholder="Ví dụ: an.nguyen@example.com">
        <?php if (!empty($errors['email'])): ?>
            <p class="error"><?= e($errors['email']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="phone">Số điện thoại</label>
        <input type="text" id="phone" name="phone" value="<?= e($old['phone'] ?? '') ?>" placeholder="Ví dụ: 0901000001">
        <?php if (!empty($errors['phone'])): ?>
            <p class="error"><?= e($errors['phone']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="gender">Giới tính</label>
        <select id="gender" name="gender">
            <option value="male" <?= ($old['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Nam</option>
            <option value="female" <?= ($old['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Nữ</option>
            <option value="other" <?= ($old['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Khác</option>
        </select>
        <?php if (!empty($errors['gender'])): ?>
            <p class="error"><?= e($errors['gender']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="status">Trạng thái hồ sơ</label>
        <select id="status" name="status">
            <option value="active" <?= ($old['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Hoạt động</option>
            <option value="inactive" <?= ($old['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Tạm ngưng</option>
        </select>
        <?php if (!empty($errors['status'])): ?>
            <p class="error"><?= e($errors['status']) ?></p>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="note">Ghi chú tình trạng bệnh lý</label>
        <textarea id="note" name="note"><?= e($old['note'] ?? '') ?></textarea>
    </div>

    <div style="display: flex; gap: 12px; margin-top: 12px;">
        <button type="submit" class="btn primary">Cập Nhật Thông Tin</button>
        <a href="/patients" class="btn secondary">Hủy Bỏ</a>
    </div>
</form>
<?php
$content = ob_get_clean();
$title = 'Sửa Bệnh Nhân #' . e($id);
require __DIR__ . '/../layout.php';
