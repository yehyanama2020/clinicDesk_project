<?php

/**
 * ==================================
 * User Controller
 * ==================================
 * مسؤول عن:
 * - عرض المستخدمين
 * - إضافة مستخدم
 * - تعديل مستخدم
 * - حذف مستخدم
 */

require_once 'models/BaseModel.php';
require_once 'models/UserModel.php';

class UserController
{
    /**
     * موديل المستخدمين
     */
    private UserModel $userModel;

    /**
     * Constructor
     */
    public function __construct()
    {
        // السماح فقط للمسؤول
        Auth::requireRole('admin');

        $this->userModel = new UserModel();
    }

    /**
     * عرض جميع المستخدمين
     */
    // public function index()
    // {
    //     $users = $this->userModel->getAll();

    //     require 'views/users/index.php';
    // }

    public function index()
    {


        $users = $this->userModel->getAll();

        require 'views/users/index.php';
    }

    /**
     * عرض نموذج إضافة مستخدم
     */
    public function create()
    {
        require 'views/users/create.php';
    }

    /**
     * حفظ مستخدم جديد
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=users');
        }

        $data = [

            'name' => sanitize($_POST['name'] ?? ''),

            'email' => sanitize($_POST['email'] ?? ''),

            'password' => password_hash(
                $_POST['password'],
                PASSWORD_DEFAULT
            ),

            'role' => sanitize($_POST['role'] ?? 'patient'),

            'phone' => sanitize($_POST['phone'] ?? ''),

            // صورة افتراضية
            'avatar' => '',

            // المستخدم مفعل افتراضياً
            'is_active' => 1
        ];

        $result = $this->userModel->create($data);

        if ($result) {
            $_SESSION['success'] =
                'تم إنشاء المستخدم بنجاح';
        } else {
            $_SESSION['error'] =
                'فشل إنشاء المستخدم';
        }

        redirect('index.php?page=users');
    }

    /**
     * عرض نموذج التعديل
     */
    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);

        $user = $this->userModel->findById($id);

        if (!$user) {
            $_SESSION['error'] =
                'المستخدم غير موجود';

            redirect('index.php?page=users');
        }

        require 'views/users/edit.php';
    }

    /**
     * حفظ التعديلات
     */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=users');
        }

        $id = (int) ($_POST['id'] ?? 0);

        $data = [

            'name' => sanitize($_POST['name'] ?? ''),

            'email' => sanitize($_POST['email'] ?? ''),

            'role' => sanitize($_POST['role'] ?? ''),

            'phone' => sanitize($_POST['phone'] ?? '')
        ];

        $result =
            $this->userModel->update(
                $id,
                $data
            );

        if ($result) {
            $_SESSION['success'] =
                'تم تحديث المستخدم بنجاح';
        } else {
            $_SESSION['error'] =
                'فشل تحديث المستخدم';
        }

        redirect('index.php?page=users');
    }

    /**
     * حذف مستخدم
     */
    public function delete()
    {
        $id = (int) ($_GET['id'] ?? 0);

        $result =
            $this->userModel->delete($id);

        if ($result) {
            $_SESSION['success'] =
                'تم حذف المستخدم بنجاح';
        } else {
            $_SESSION['error'] =
                'فشل حذف المستخدم';
        }

        redirect('index.php?page=users');
    }
}