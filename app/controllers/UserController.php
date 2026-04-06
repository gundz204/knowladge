<?php
require_once __DIR__ . '/../models/User.php';

class UserController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // Tampilkan semua user
    public function index()
    {
        return $this->userModel->getAllUsers();
    }

    // Tambah user
    // Tambah user
    public function store($data)
    {
        try {
            $this->userModel->addUser($data['name'], $data['email'], $data['password'], $data['role']);
            // Sukses → redirect ke halaman user management
            header("Location: ../../app/views/admin/user_management.php?success=1");
            exit;
        } catch (PDOException $e) {
            // Gagal → redirect tapi bawa pesan error
            $error = urlencode($e->getMessage());
            header("Location: ../../app/views/admin/user_management.php?error=$error");
            exit;
        }
    }


    // Update user
    public function update($data)
    {
        $this->userModel->updateUser($data['id'], $data['name'], $data['email'], $data['role']);
        header("Location: ../../app/views/admin/user_management.php");
    }

    // Hapus user
    public function destroy($id)
    {
        $this->userModel->deleteUser($id);
        header("Location: ../../app/views/admin/user_management.php");
    }
}
