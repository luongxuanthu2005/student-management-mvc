<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/MajorModel.php';

/**
 * Controller quản lý Chuyên ngành (hiển thị, thêm, sửa, xóa).
 */
class MajorController extends BaseController {
    private $majorModel;

    public function __construct() {
        parent::__construct();
        $this->majorModel = new MajorModel($this->db);
    }

    /**
     * Hiển thị danh sách chuyên ngành.
     */
    public function index() {
        $majors = $this->majorModel->all();
        require_once __DIR__ . '/../views/majors/index.php';
    }

    /**
     * Thêm mới chuyên ngành (chỉ admin).
     */
    public function create() {
        $this->requireAdmin();
        $error = '';
        $formData = ['major_code' => '', 'major_name' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_code = trim($_POST['major_code'] ?? '');
            $major_name = trim($_POST['major_name'] ?? '');
            $formData = compact('major_code', 'major_name');

            if ($major_code === '' || $major_name === '') {
                $error = "Vui lòng nhập đầy đủ mã và tên chuyên ngành!";
            } elseif (mb_strlen($major_code) > 5) {
                $error = "Mã chuyên ngành tối đa 5 ký tự!";
            } elseif (mb_strlen($major_name) > 100) {
                $error = "Tên chuyên ngành tối đa 100 ký tự!";
            } elseif ($this->majorModel->findById($major_code)) {
                $error = "Mã chuyên ngành này đã tồn tại!";
            } elseif ($this->majorModel->create($major_code, $major_name)) {
                $this->setFlash('success', "Thêm chuyên ngành thành công!");
                $this->redirect("index.php?action=majors");
            } else {
                $error = "Thêm mới chuyên ngành thất bại!";
            }
        }

        require_once __DIR__ . '/../views/majors/create.php';
    }

    /**
     * Cập nhật chuyên ngành (chỉ admin).
     */
    public function edit($id = null) {
        $this->requireAdmin();
        if (!$id) {
            $this->redirect("index.php?action=majors");
        }
        $major = $this->majorModel->findById($id);
        if (!$major) {
            $this->redirect("index.php?action=majors");
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_name = trim($_POST['major_name'] ?? '');
            $major['major_name'] = $major_name;

            if ($major_name === '') {
                $error = "Tên chuyên ngành không được để trống!";
            } elseif (mb_strlen($major_name) > 100) {
                $error = "Tên chuyên ngành tối đa 100 ký tự!";
            } elseif ($this->majorModel->update($id, $major_name)) {
                $this->setFlash('success', "Cập nhật chuyên ngành thành công!");
                $this->redirect("index.php?action=majors");
            } else {
                $error = "Cập nhật chuyên ngành thất bại!";
            }
        }

        require_once __DIR__ . '/../views/majors/edit.php';
    }

    /**
     * Xóa chuyên ngành (chỉ admin).
     */
    public function delete($id = null) {
        $this->requireAdmin();
        if ($id && $this->majorModel->findById($id)) {
            if ($this->majorModel->delete($id)) {
                $this->setFlash('success', "Đã xóa chuyên ngành " . $id . "!");
            } else {
                $this->setFlash('error', "Xóa chuyên ngành thất bại!");
            }
        }
        $this->redirect("index.php?action=majors");
    }
}
