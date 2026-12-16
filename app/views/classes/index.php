
<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH LỚP HỌC</h4>

        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=class-create"
               class="btn btn-success">
                + Thêm lớp
            </a>
        <?php endif; ?>
    </div>

    <?php if (isset($_GET['message'])): ?>
        <?php if ($_GET['message'] === 'deleted'): ?>
            <div class="alert alert-success">
                Xóa lớp thành công!
            </div>
        <?php elseif ($_GET['message'] === 'has_students'): ?>
            <div class="alert alert-warning">
                Không thể xóa lớp vì vẫn còn sinh viên thuộc lớp này!
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Chuyên ngành</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($classes)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Chưa có lớp học nào.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($classes as $class): ?>
                        <tr>
                            <td>
                                <strong>
                                    <?= htmlspecialchars($class['class_code']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($class['class_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($class['major_name']) ?>
                            </td>

                            <td class="text-center">
                                <a href="index.php?action=students&class_code=<?= urlencode($class['class_code']) ?>"
                                   class="btn btn-info btn-sm">
                                    Xem sinh viên
                                </a>

                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="index.php?action=class-edit&id=<?= urlencode($class['class_code']) ?>"
                                       class="btn btn-warning btn-sm">
                                        Sửa
                                    </a>

                                    <a href="index.php?action=class-delete&id=<?= urlencode($class['class_code']) ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Bạn có chắc muốn xóa lớp này?')">
                                        Xóa
                                    </a>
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