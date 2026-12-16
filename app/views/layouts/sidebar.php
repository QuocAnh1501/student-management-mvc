
<?php
/** @var array $classes */
$classes = $classes ?? [];
?>

<div class="col-md-3">
    <div class="list-group mb-4">
        <a href="index.php?action=students"
           class="list-group-item list-group-item-action fw-bold">
            Tất cả Sinh viên
        </a>
    </div>

    <div class="card">
        <div class="card-header bg-secondary text-white fw-bold">
            Lọc theo Lớp
        </div>

        <div class="list-group list-group-flush">
            <?php foreach ($classes as $class): ?>
                <a href="index.php?action=students&class_code=<?= urlencode($class['class_code']) ?>"
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= (isset($_GET['class_code']) && $_GET['class_code'] == $class['class_code']) ? 'fw-bold text-primary bg-light' : '' ?>">

                    <?= htmlspecialchars($class['class_name']) ?>

                    <span class="badge bg-secondary rounded-pill">
                        <?= htmlspecialchars($class['class_code']) ?>
                    </span>
                </a>
            <?php endforeach; ?>

            <?php if (empty($classes)): ?>
                <div class="list-group-item text-muted">
                    Chưa có dữ liệu lớp học.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
