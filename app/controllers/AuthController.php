<?php
session_start();
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // Login manual
    public function login($data)
    {
        $email = $data['email'];
        $password = $data['password'];

        $result = $this->userModel->login($email, $password);

        if ($result['success']) {
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['user_name'] = $result['user']['name'];
            $_SESSION['role'] = $result['user']['role'];
            $_SESSION['user_email'] = $result['user']['email'];
            $role = $result['user']['role'];

            // Redirect berdasarkan role
            if ($role === 'admin') {
                header("Location: ../../app/views/admin/dashboard.php");
            } else {
                header("Location: ../../app/views/user/dashboard.php");
            }
            exit;
        } else {
            $error = urlencode($result['message']);
            header("Location: ../../app/views/auth/login.php?error=$error");
            exit;
        }
    }


    // Register manual
    public function register($data)
    {
        $name = $data['name'];
        $email = $data['email'];
        $password = $data['password'];
        $role = 'user';

        $result = $this->userModel->register($name, $email, $password, $role);

        if ($result['success']) {
            header("Location: ../../views/auth/login.php?success=" . urlencode($result['message']));
            exit;
        } else {
            header("Location: ../../views/auth/register.php?error=" . urlencode($result['message']));
            exit;
        }
    }

    // Login Google
    public function loginGoogle($google_id, $name, $email, $access_token = null, $refresh_token = null, $expires_in = null)
    {
        if (!$google_id || !$name || !$email) {
            die('Data Google tidak lengkap.');
        }

        $result = $this->userModel->loginGoogle($google_id, $name, $email, $access_token, $refresh_token, $expires_in);

        if ($result['success']) {
            $user = $result['user'];
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                header("Location: ../../views/admin/dashboard.php");
            } else {
                header("Location: ../../views/user/dashboard.php");
            }
            exit;
        } else {
            header("Location: ../../views/auth/login.php?error=Login+Google+gagal");
            exit;
        }
    }

    // Logout
    public function logout()
    {
        session_destroy();
        header("Location: ../../app/views/auth/login.php");
        exit;
    }
}
