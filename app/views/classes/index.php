<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-3">
    <div class="list-group mb-4">
        <a href="index.php?action=classes" class="list-group-item list-group-item-action fw-bold <?= empty($selected_major) ? 'active' : '' ?>">
            Tất cả Lớp học
        </a>
    </div>
    <div class="card">
        <div class="card-header bg-secondary text-white fw-bold">
            Lọc theo Chuyên ngành
        </div>
        <div class="list-group list-group-flush">
            <?php foreach ($majors as $m): ?>
                <a href="index.php?action=classes&major_code=<?= urlencode($m['major_code']) ?>"
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= ($selected_major === $m['major_code']) ? 'fw-bold text-primary bg-light' : '' ?>">
                    <?= htmlspecialchars($m['major_name']) ?>
                    <span class="badge bg-secondary rounded-pill"><?= htmlspecialchars($m['major_code']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>
            DANH SÁCH LỚP HỌC
            <?php if (!empty($selected_major)): ?>
                - NGÀNH <?= htmlspecialchars($selected_major) ?>
            <?php endif; ?>
        </h4>
        <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
            <a href="index.php?action=class-create" class="btn btn-success">+ Thêm lớp học</a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã lớp</th>
                    <th>Tên lớp học</th>
                    <th>Chuyên ngành</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($classes)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">Không có lớp học nào trong danh sách.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($classes as $c): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($c['class_code']) ?></strong></td>
                            <td><?= htmlspecialchars($c['class_name']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($c['major_name']) ?></span></td>
                            <td class="text-center">
                                <a href="index.php?action=students&class_code=<?= urlencode($c['class_code']) ?>" class="btn btn-info btn-sm">Sinh viên</a>
                                <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                                    <a href="index.php?action=class-edit&id=<?= urlencode($c['class_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <a href="index.php?action=class-delete&id=<?= urlencode($c['class_code']) ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Xóa lớp học này sẽ xóa toàn bộ sinh viên thuộc lớp! Bạn có chắc chắn?')">Xóa</a>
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
