<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Mini Clinic App') ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<nav class="navbar">
    <a href="/" class="brand">🏥 Clinic App</a>
    <a href="/">Dashboard</a>
    <a href="/patients">Bệnh Nhân</a>
    <a href="/patients/create">+ Thêm Bệnh Nhân</a>
    <a href="/appointments">Lịch Hẹn</a>
    <a href="/appointments/create">+ Thêm Lịch Hẹn</a>
    <a href="/health">DB Health</a>
</nav>

<main class="container">
    <?php if ($success = flash_get('success')): ?>
        <div class="alert success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($danger = flash_get('danger')): ?>
        <div class="alert danger"><?= e($danger) ?></div>
    <?php endif; ?>

    <?= $content ?? '' ?>
</main>
</body>
</html>
