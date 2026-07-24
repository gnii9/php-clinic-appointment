<?php ob_start(); ?>
<div class="page-header">
    <div>
        <h1>Quản Lý Lịch Hẹn Khám</h1>
        <p style="color: var(--text-muted); margin-top: -6px;">Danh sách lịch hẹn đặt trước của bệnh nhân</p>
    </div>
    <div>
        <a class="btn primary" href="/appointments/create">+ Đặt Lịch Hẹn Mới</a>
    </div>
</div>

<form method="get" action="/appointments" class="toolbar">
    <input type="hidden" name="page" value="1">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Tìm theo mã lịch hẹn, tên/email bệnh nhân, hoặc bác sĩ...">
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="direction" value="<?= e($direction) ?>">
    <button type="submit" class="btn primary">Tìm kiếm</button>
    <?php if ($q !== ''): ?>
        <a href="/appointments" class="btn secondary">Xóa tìm kiếm</a>
    <?php endif; ?>
</form>

<div class="table-responsive">
    <table>
        <thead>
        <tr>
            <th><a href="/appointments?<?= e(query_string(['sort' => 'id', 'direction' => ($sort === 'id' && $direction === 'asc') ? 'desc' : 'asc'])) ?>">ID ⇕</a></th>
            <th><a href="/appointments?<?= e(query_string(['sort' => 'appointment_code', 'direction' => ($sort === 'appointment_code' && $direction === 'asc') ? 'desc' : 'asc'])) ?>">Mã Lịch Hẹn ⇕</a></th>
            <th><a href="/appointments?<?= e(query_string(['sort' => 'patient_name', 'direction' => ($sort === 'patient_name' && $direction === 'asc') ? 'desc' : 'asc'])) ?>">Bệnh Nhân ⇕</a></th>
            <th>Email</th>
            <th>Bác Sĩ Phụ Trách</th>
            <th><a href="/appointments?<?= e(query_string(['sort' => 'appointment_date', 'direction' => ($sort === 'appointment_date' && $direction === 'asc') ? 'desc' : 'asc'])) ?>">Giờ Khám ⇕</a></th>
            <th><a href="/appointments?<?= e(query_string(['sort' => 'fee', 'direction' => ($sort === 'fee' && $direction === 'asc') ? 'desc' : 'asc'])) ?>">Chi Phí (VNĐ) ⇕</a></th>
            <th>Trạng Thái</th>
            <th>Thao Tác</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($appointments)): ?>
            <tr>
                <td colspan="9" style="text-align: center; color: var(--text-muted); padding: 24px;">Không tìm thấy lịch hẹn khám nào trong hệ thống.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($appointments as $apt): ?>
                <tr>
                    <td><?= e($apt['id']) ?></td>
                    <td><code style="font-weight: 700; color: #0284c7;"><?= e($apt['appointment_code']) ?></code></td>
                    <td><strong><?= e($apt['patient_name']) ?></strong></td>
                    <td><?= e($apt['patient_email'] ?: 'N/A') ?></td>
                    <td><?= e($apt['doctor_name']) ?></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($apt['appointment_date']))) ?></td>
                    <td><strong><?= e(number_format((float)$apt['fee'], 0, ',', '.')) ?> đ</strong></td>
                    <td>
                        <span class="badge <?= e($apt['status']) ?>">
                            <?php
                                $statusLabels = [
                                    'pending' => 'Chờ khám',
                                    'confirmed' => 'Đã xác nhận',
                                    'completed' => 'Đã hoàn thành',
                                    'cancelled' => 'Đã hủy',
                                ];
                                echo e($statusLabels[$apt['status']] ?? $apt['status']);
                            ?>
                        </span>
                    </td>
                    <td class="actions">
                        <a href="/appointments/edit?id=<?= e($apt['id']) ?>">Sửa</a>
                        <form method="post" action="/appointments/delete" class="inline-form" onsubmit="return confirm('Bạn có chắc chắn muốn xóa lịch hẹn này?')">
                            <input type="hidden" name="id" value="<?= e($apt['id']) ?>">
                            <button type="submit" class="link-btn danger">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="pagination">
    <div style="color: var(--text-muted); font-size: 0.9rem;">
        Hiển thị tổng cộng <strong><?= e($total) ?></strong> kết quả (Trang <?= e($page) ?> / <?= e($totalPages) ?>)
    </div>
    <div class="pagination-controls">
        <?php if ($page > 1): ?>
            <a href="/appointments?<?= e(query_string(['page' => $page - 1])) ?>">&laquo; Trang Trước</a>
        <?php endif; ?>

        <?php if ($page < $totalPages): ?>
            <a href="/appointments?<?= e(query_string(['page' => $page + 1])) ?>">Trang Sau &raquo;</a>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Quản Lý Lịch Hẹn Khám - Clinic App';
require __DIR__ . '/../layout.php';
