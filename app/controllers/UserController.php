<?php
// app/controllers/UserController.php
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../models/UserModel.php';

/**
 * Controller quản lý Người dùng (chỉ dành cho admin).
 */
class UserController extends BaseController {
    private $userModel;
    private const ALLOWED_ROLES = ['admin', 'user'];

    public function __construct() {
        parent::__construct();
        $this->requireAdmin();
        $this->userModel = new UserModel($this->db);
    }

    /**
     * Hiển thị danh sách tài khoản người dùng.
     */
    public function index() {
        $users = $this->userModel->all();
        require_once __DIR__ . '/../views/users/index.php';
    }

    /**
     * Thêm mới người dùng.
     */
    public function create() {
        $error = '';
        $formData = ['username' => '', 'role' => 'user'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $role     = trim($_POST['role'] ?? 'user');
            $formData = ['username' => $username, 'role' => $role];

            if ($username === '' || $password === '') {
                $error = "Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu!";
            } elseif (mb_strlen($username) > 50) {
                $error = "Tên đăng nhập tối đa 50 ký tự!";
            } elseif (!in_array($role, self::ALLOWED_ROLES, true)) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($this->userModel->findByUsername($username)) {
                $error = "Tên đăng nhập này đã tồn tại!";
            } elseif ($this->userModel->create($username, $password, $role)) {
                $this->setFlash('success', "Thêm người dùng thành công!");
                $this->redirect("index.php?action=users");
            } else {
                $error = "Thêm mới người dùng thất bại!";
            }
        }

        require_once __DIR__ . '/../views/users/create.php';
    }

    /**
     * Cập nhật vai trò và mật khẩu (tùy chọn) của người dùng.
     */
    public function edit($id = null) {
        if (!$id) {
            $this->redirect("index.php?action=users");
        }
        $user = $this->userModel->findByUsername($id);
        if (!$user) {
            $this->redirect("index.php?action=users");
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $role     = trim($_POST['role'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $user['role'] = $role;

            if (!in_array($role, self::ALLOWED_ROLES, true)) {
                $error = "Vai trò không hợp lệ!";
            } elseif ($this->userModel->update($id, $role, $password)) {
                // Đồng bộ lại session nếu admin đang tự sửa tài khoản của chính mình
                if ($id === ($_SESSION['user']['username'] ?? '')) {
                    $_SESSION['user']['role'] = $role;
                }
                $this->setFlash('success', "Cập nhật người dùng thành công!");
                $this->redirect("index.php?action=users");
            } else {
                $error = "Cập nhật người dùng thất bại!";
            }
        }

        require_once __DIR__ . '/../views/users/edit.php';
    }

    /**
     * Xóa tài khoản người dùng (chặn tự xóa chính mình).
     */
    public function delete($id = null) {
        if (!$id) {
            $this->redirect("index.php?action=users");
        }
        if ($id === ($_SESSION['user']['username'] ?? '')) {
            $this->setFlash('error', "Không thể tự xóa tài khoản đang đăng nhập!");
            $this->redirect("index.php?action=users");
        }
        if ($this->userModel->findByUsername($id)) {
            if ($this->userModel->delete($id)) {
                $this->setFlash('success', "Đã xóa người dùng " . $id . "!");
            } else {
                $this->setFlash('error', "Xóa người dùng thất bại!");
            }
        }
        $this->redirect("index.php?action=users");
    }
}
