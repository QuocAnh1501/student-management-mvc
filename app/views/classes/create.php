<?php
/** @var array $majors */
/** @var string $error */
?>
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="col-md-9">
    <h4 class="mb-3">THÊM LỚP HỌC</h4>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?action=class-create">
        <div class="mb-3">
            <label class="form-label">Mã lớp</label>
            <input type="text"
                   name="class_code"
                   class="form-control"
                   value="<?= htmlspecialchars($_POST['class_code'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tên lớp</label>
            <input type="text"
                   name="class_name"
                   class="form-control"
                   value="<?= htmlspecialchars($_POST['class_name'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Chuyên ngành</label>
            <select name="major_code" class="form-select" required>
                <option value="">-- Chọn chuyên ngành --</option>

                <?php foreach ($majors as $major): ?>
                    <option value="<?= htmlspecialchars($major['major_code']) ?>"
                        <?= (($_POST['major_code'] ?? '') === $major['major_code']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($major['major_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-success">
            Thêm lớp
        </button>

        <a href="index.php?action=classes" class="btn btn-secondary">
            Quay lại
        </a>
    </form>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>