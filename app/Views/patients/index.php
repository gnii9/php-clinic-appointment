<?php ob_start(); ?>
<div class="page-header">
    <div>
        <h1>Quản Lý Bệnh Nhân</h1>
        <p style="color: var(--text-muted); margin-top: -6px;">Danh sách bệnh nhân đăng ký khám tại phòng khám</p>
    </div>
    <div>
        <a class="btn primary" href="/patients/create">+ Thêm Bệnh Nhân Mới</a>
    </div>
</div>

<form method="get" action="/patients" class="toolbar">
    <input type="hidden" name="page" value="1">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="Tìm theo tên, email hoặc số điện thoại...">
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="direction" value="<?= e($direction) ?>">
    <button type="submit" class="btn primary">Tìm kiếm</button>
    <?php if ($q !== ''): ?>
        <a href="/patients" class="btn secondary">Xóa tìm kiếm</a>
    <?php endif; ?>
</form>

<div class="table-responsive">
    <table>
        <thead>
        <tr>
            <th><a href="/patients?<?= e(query_string(['sort' => 'id', 'direction' => ($sort === 'id' && $direction === 'asc') ? 'desc' : 'asc'])) ?>">ID ⇕</a></th>
            <th><a href="/patients?<?= e(query_string(['sort' => 'name', 'direction' => ($sort === 'name' && $direction === 'asc') ? 'desc' : 'asc'])) ?>">Họ và Tên ⇕</a></th>
            <th><a href="/patients?<?= e(query_string(['sort' => 'email', 'direction' => ($sort === 'email' && $direction === 'asc') ? 'desc' : 'asc'])) ?>">Email ⇕</a></th>
            <th>Số Điện Thoại</th>
            <th>Giới Tính</th>
            <th>Trạng Thái</th>
            <th><a href="/patients?<?= e(query_string(['sort' => 'created_at', 'direction' => ($sort === 'created_at' && $direction === 'asc') ? 'desc' : 'asc'])) ?>">Ngày Tạo ⇕</a></th>
            <th>Thao Tác</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($patients)): ?>
            <tr>
                <td colspan="8" style="text-align: center; color: var(--text-muted); padding: 24px;">Không tìm thấy bệnh nhân nào trong hệ thống.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($patients as $patient): ?>
                <tr>
                    <td><?= e($patient['id']) ?></td>
                    <td><strong><?= e($patient['name']) ?></strong></td>
                    <td><?= e($patient['email']) ?></td>
                    <td><?= e($patient['phone'] ?: 'N/A') ?></td>
                    <td><?= e($patient['gender'] === 'male' ? 'Nam' : ($patient['gender'] === 'female' ? 'Nữ' : 'Khác')) ?></td>
                    <td>
                        <span class="badge <?= e($patient['status']) ?>">
                            <?= e($patient['status'] === 'active' ? 'Hoạt động' : 'Tạm ngưng') ?>
                        </span>
                    </td>
                    <td><?= e(date('d/m/Y H:i', strtotime($patient['created_at']))) ?></td>
                    <td class="actions">
                        <a href="/patients/edit?id=<?= e($patient['id']) ?>">Sửa</a>
                        <form method="post" action="/patients/delete" class="inline-form" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bệnh nhân này?')">
                            <input type="hidden" name="id" value="<?= e($patient['id']) ?>">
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
            <a href="/patients?<?= e(query_string(['page' => $page - 1])) ?>">&laquo; Trang Trước</a>
        <?php endif; ?>

        <?php if ($page < $totalPages): ?>
            <a href="/patients?<?= e(query_string(['page' => $page + 1])) ?>">Trang Sau &raquo;</a>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Quản Lý Bệnh Nhân - Clinic App';
require __DIR__ . '/../layout.php';
