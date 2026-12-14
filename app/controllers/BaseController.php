<?php
// app/controllers/BaseController.php
require_once __DIR__ . '/../../config/DataBase.php';

/**
 * Controller cơ sở dùng chung kiểm tra đăng nhập, phân quyền và tiện ích điều hướng.
 */
class BaseController {
    protected $db;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->requireLogin();
        $this->db = new DataBase();
    }

    /**
     * Yêu cầu người dùng đã đăng nhập, nếu chưa sẽ chuyển về trang login.
     */
    protected function requireLogin() {
        if (!isset($_SESSION['user'])) {
            $this->redirect('index.php?action=login');
        }
    }

    /**
     * Yêu cầu quyền admin, từ chối nếu là tài khoản user thường.
     */
    protected function requireAdmin() {
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }

    /**
     * Chuyển hướng và kết thúc thực thi.
     */
    protected function redirect($url) {
        header("Location: " . $url);
        exit();
    }

    /**
     * Lưu thông báo tạm (flash message) trong session cho lần tải trang tiếp theo.
     */
    protected function setFlash($type, $message) {
        $_SESSION['flash'][$type] = $message;
    }
}
