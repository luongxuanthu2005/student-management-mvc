<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH CHUYÊN NGÀNH</h4>
        <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
            <a href="index.php?action=major-create" class="btn btn-success">+ Thêm chuyên ngành</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th width="20%">Mã ngành</th>
                    <th>Tên chuyên ngành</th>
                    <th class="text-center" width="25%">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($majors)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">Không có chuyên ngành nào trong danh sách.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($majors as $m): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($m['major_code']) ?></strong></td>
                            <td><?= htmlspecialchars($m['major_name']) ?></td>
                            <td class="text-center">
                                <a href="index.php?action=classes&major_code=<?= urlencode($m['major_code']) ?>" class="btn btn-info btn-sm">Xem lớp</a>
                                <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                                    <a href="index.php?action=major-edit&id=<?= urlencode($m['major_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <a href="index.php?action=major-delete&id=<?= urlencode($m['major_code']) ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Xóa chuyên ngành này sẽ xóa toàn bộ lớp và sinh viên thuộc ngành! Bạn có chắc chắn?')">Xóa</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
