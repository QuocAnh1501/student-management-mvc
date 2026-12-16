
<?php
// app/controllers/ClassController.php

require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';

class ClassController {
    private $db;
    private $classModel;

    // 1. Khởi tạo Controller
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }

        $this->db = new DataBase();
        $this->classModel = new ClassModel($this->db);
    }

    // 2. Kiểm tra quyền Admin
    private function checkAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>
                Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!
            </h3>");
        }
    }

    // 3. Lấy danh sách chuyên ngành cho form
    private function getMajors() {
        $pdo = $this->db->getConnection();

        $stmt = $pdo->prepare(
            "SELECT major_code, major_name FROM majors
             ORDER BY major_code ASC"
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    // 4. Kiểm tra chuyên ngành có tồn tại không
    private function majorExists($major_code) {
        $pdo = $this->db->getConnection();

        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM majors
             WHERE major_code = :major_code"
        );

        $stmt->execute([':major_code' => $major_code]);

        return $stmt->fetchColumn() > 0;
    }

    // 5. Hiển thị danh sách lớp
    public function index() {
        $classes = $this->classModel->all();

        require_once __DIR__ . '/../views/classes/index.php';
    }

    // 6. Hiển thị form thêm lớp và xử lý thêm lớp
    public function create() {
        $this->checkAdmin();

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class_code = strtoupper(trim($_POST['class_code'] ?? ''));
            $class_name = trim($_POST['class_name'] ?? '');
            $major_code = trim($_POST['major_code'] ?? '');

            if ($class_code === '' || $class_name === '' || $major_code === '') {
                $error = "Vui lòng nhập đầy đủ thông tin!";
            } elseif ($this->classModel->findById($class_code)) {
                $error = "Mã lớp này đã tồn tại!";
            } elseif (!$this->majorExists($major_code)) {
                $error = "Chuyên ngành không tồn tại!";
            } else {
                $this->classModel->class_code = $class_code;
                $this->classModel->class_name = $class_name;
                $this->classModel->major_code = $major_code;

                if ($this->classModel->save(false)) {
                    header("Location: index.php?action=classes");
                    exit();
                } else {
                    $error = "Thêm lớp thất bại!";
                }
            }
        }

        $majors = $this->getMajors();

        require_once __DIR__ . '/../views/classes/create.php';
    }

    // 7. Hiển thị form sửa lớp và xử lý cập nhật
    public function edit($id) {
        $this->checkAdmin();

        $class = $this->classModel->findById($id);

        if (!$class) {
            header("Location: index.php?action=classes");
            exit();
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class_name = trim($_POST['class_name'] ?? '');
            $major_code = trim($_POST['major_code'] ?? '');

            if ($class_name === '' || $major_code === '') {
                $error = "Vui lòng nhập đầy đủ thông tin!";
            } elseif (!$this->majorExists($major_code)) {
                $error = "Chuyên ngành không tồn tại!";
            } else {
                $this->classModel->class_code = $id;
                $this->classModel->class_name = $class_name;
                $this->classModel->major_code = $major_code;

                if ($this->classModel->save(true)) {
                    header("Location: index.php?action=classes");
                    exit();
                } else {
                    $error = "Cập nhật lớp thất bại!";
                }
            }

            // Giữ lại dữ liệu vừa nhập nếu có lỗi
            $class['class_name'] = $class_name;
            $class['major_code'] = $major_code;
        }

        $majors = $this->getMajors();

        require_once __DIR__ . '/../views/classes/edit.php';
    }

    // 8. Xóa lớp
    public function delete($id) {
        $this->checkAdmin();

        $class = $this->classModel->findById($id);

        if (!$class) {
            header("Location: index.php?action=classes");
            exit();
        }

        if ($this->classModel->delete($id)) {
            header("Location: index.php?action=classes&message=deleted");
        } else {
            header("Location: index.php?action=classes&message=has_students");
        }

        exit();
    }
}