<?php

class AuthController extends Controller {

    public function loginForm() {
        if (isset($_SESSION['user_id'])) {
            $this->redirectDashboard($_SESSION['user_role']);
        }
        $this->view('auth/login');
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
        }

        // CSRF Check
        verify_csrf_token($_POST['csrf_token'] ?? '');

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            set_flash('error', 'Please enter email and password.');
            $_SESSION['old'] = ['email' => $email];
            $this->redirect('/login');
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && $user['status'] === 'active' && password_verify($password, $user['password'])) {
            // Success - Regenerate session ID for security
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_email'] = $user['email'];

            $this->redirectDashboard($user['role']);
        } else {
            set_flash('error', 'Invalid email or password, or account inactive.');
            $_SESSION['old'] = ['email' => $email];
            $this->redirect('/login');
        }
    }

    public function logout() {
        $_SESSION = array(); // Unset all session variables

        // If it's desired to kill the session, also delete the persistent session cookie.
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        session_destroy(); // Destroy the session on the server

        session_start();
        session_regenerate_id(true);
        set_flash('success', 'You have been successfully logged out.');
        $this->redirect('/login');
    }

    private function redirectDashboard($role) {
        if ($role === 'admin') {
            $this->redirect('/admin/dashboard');
        } else {
            $this->redirect('/employee/dashboard');
        }
    }
}
