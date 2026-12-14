<?php
// app/controllers/ClassController.php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';

/**
 * Controller quản lý Lớp học (hiển thị, thêm, sửa, xóa).
 */
class ClassController extends BaseController {
    private $classModel;
    private $majorModel;

    public function __construct() {
        parent::__construct();
        $this->classModel = new ClassModel($this->db);
        $this->majorModel = new MajorModel($this->db);
    }

    /**
     * Hiển thị danh sách lớp học (hỗ trợ lọc theo chuyên ngành).
     */
    public function index() {
        $selected_major = isset($_GET['major_code']) && $_GET['major_code'] !== '' ? $_GET['major_code'] : null;
        $classes = $this->classModel->all($selected_major);
        $majors  = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/index.php';
    }

    /**
     * Thêm mới lớp học (chỉ admin).
     */
    public function create() {
        $this->requireAdmin();
        $error = '';
        $formData = ['class_code' => '', 'class_name' => '', 'major_code' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class_code = trim($_POST['class_code'] ?? '');
            $class_name = trim($_POST['class_name'] ?? '');
            $major_code = trim($_POST['major_code'] ?? '');
            $formData = compact('class_code', 'class_name', 'major_code');

            if ($class_code === '' || $class_name === '' || $major_code === '') {
                $error = "Vui lòng nhập đầy đủ thông tin lớp học!";
            } elseif (mb_strlen($class_code) > 15) {
                $error = "Mã lớp tối đa 15 ký tự!";
            } elseif (mb_strlen($class_name) > 100) {
                $error = "Tên lớp tối đa 100 ký tự!";
            } elseif (!$this->majorModel->findById($major_code)) {
                $error = "Chuyên ngành được chọn không tồn tại!";
            } elseif ($this->classModel->findById($class_code)) {
                $error = "Mã lớp này đã tồn tại!";
            } elseif ($this->classModel->create($class_code, $class_name, $major_code)) {
                $this->setFlash('success', "Thêm lớp học thành công!");
                $this->redirect("index.php?action=classes");
            } else {
                $error = "Thêm mới lớp học thất bại!";
            }
        }

        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/create.php';
    }

    /**
     * Cập nhật thông tin lớp học (chỉ admin).
     */
    public function edit($id = null) {
        $this->requireAdmin();
        if (!$id) {
            $this->redirect("index.php?action=classes");
        }
        $class = $this->classModel->findById($id);
        if (!$class) {
            $this->redirect("index.php?action=classes");
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class_name = trim($_POST['class_name'] ?? '');
            $major_code = trim($_POST['major_code'] ?? '');
            $class['class_name'] = $class_name;
            $class['major_code'] = $major_code;

            if ($class_name === '' || $major_code === '') {
                $error = "Vui lòng nhập đầy đủ thông tin lớp học!";
            } elseif (mb_strlen($class_name) > 100) {
                $error = "Tên lớp tối đa 100 ký tự!";
            } elseif (!$this->majorModel->findById($major_code)) {
                $error = "Chuyên ngành được chọn không tồn tại!";
            } elseif ($this->classModel->update($id, $class_name, $major_code)) {
                $this->setFlash('success', "Cập nhật lớp học thành công!");
                $this->redirect("index.php?action=classes");
            } else {
                $error = "Cập nhật lớp học thất bại!";
            }
        }

        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/classes/edit.php';
    }

    /**
     * Xóa lớp học (chỉ admin).
     */
    public function delete($id = null) {
        $this->requireAdmin();
        if ($id && $this->classModel->findById($id)) {
            if ($this->classModel->delete($id)) {
                $this->setFlash('success', "Đã xóa lớp học " . $id . "!");
            } else {
                $this->setFlash('error', "Xóa lớp học thất bại!");
            }
        }
        $this->redirect("index.php?action=classes");
    }
}
