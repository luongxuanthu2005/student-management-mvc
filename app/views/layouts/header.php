<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php $currentAction = $_GET['action'] ?? 'students'; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?action=students">QLSV MVC</a>
        <?php if (isset($_SESSION['user'])): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($currentAction, 'student') === 0 ? 'active fw-bold' : '' ?>" href="index.php?action=students">Sinh viên</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($currentAction, 'class') === 0 ? 'active fw-bold' : '' ?>" href="index.php?action=classes">Lớp học</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($currentAction, 'major') === 0 ? 'active fw-bold' : '' ?>" href="index.php?action=majors">Chuyên ngành</a>
                    </li>
                    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos($currentAction, 'user') === 0 ? 'active fw-bold' : '' ?>" href="index.php?action=users">Người dùng</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <div class="d-flex align-items-center text-white">
                    <span class="me-3">Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong> (<?= htmlspecialchars($_SESSION['user']['role']) ?>)</span>
                    <a href="index.php?action=logout" class="btn btn-danger btn-sm">Đăng xuất</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</nav>
<div class="container mb-5">
    <?php foreach (['success' => 'alert-success', 'error' => 'alert-danger'] as $flashKey => $alertClass): ?>
        <?php if (!empty($_SESSION['flash'][$flashKey])): ?>
            <div class="alert <?= $alertClass ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($_SESSION['flash'][$flashKey]) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash'][$flashKey]); ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <div class="row">