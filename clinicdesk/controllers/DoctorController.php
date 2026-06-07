<?php

/**
 * ==================================
 * Doctor Controller
 * ==================================
 * مسؤول عن:
 * - عرض الأطباء
 * - إضافة طبيب
 * - تعديل طبيب
 * - حذف طبيب
 */

require_once 'models/BaseModel.php';
require_once 'models/DoctorModel.php';
require_once 'models/SpecializationModel.php';
require_once 'models/UserModel.php';

class DoctorController
{
    /**
     * موديل الأطباء
     */
    private DoctorModel $doctorModel;

    /**
     * موديل المستخدمين
     */
    private UserModel $userModel;
    /**
     * موديل التخصصات
     */
    private SpecializationModel $specializationModel;

    /**
     * Constructor
     */
    public function __construct()
    {
        // السماح فقط للمسؤول
        Auth::requireRole('admin');

        $this->doctorModel = new DoctorModel();
        $this->specializationModel = new SpecializationModel();
        $this->userModel = new UserModel();
    }

    /**
     * عرض جميع الأطباء
     */
    public function index()
    {
        $doctors = $this->doctorModel->getAll();

        require 'views/doctors/index.php';
    }

    /**
     * عرض نموذج إضافة طبيب
     */
    public function create()
    {
        // جلب المستخدمين الذين دورهم doctor
        $users =
            $this->userModel->getByRole('doctor');

        // جلب جميع التخصصات
        $specializations =
            $this->specializationModel->getAll();

        require 'views/doctors/create.php';
    }

    /**
     * حفظ طبيب جديد
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=doctors');
        }

        $data = [

            'user_id' =>
                (int) ($_POST['user_id'] ?? 0),

            'specialization_id' =>
                (int) ($_POST['specialization_id'] ?? 0),

            'bio' =>
                sanitize($_POST['bio'] ?? ''),

            // لا نستخدم رفع الصور حالياً
            'photo' => '',

            'consultation_fee' =>
                (float) ($_POST['consultation_fee'] ?? 0)

        ];

        $result =
            $this->doctorModel->create($data);

        if ($result) {
            $_SESSION['success'] =
                'تم إضافة الطبيب بنجاح';
        } else {
            $_SESSION['error'] =
                'فشل إضافة الطبيب';
        }

        redirect('index.php?page=doctors');
    }

    /**
     * عرض نموذج تعديل طبيب
     */
    public function edit()
    {
        $id = (int) ($_GET['id'] ?? 0);

        $doctor =
            $this->doctorModel->findById($id);

        if (!$doctor) {
            $_SESSION['error'] =
                'الطبيب غير موجود';

            redirect('index.php?page=doctors');
        }

        $specializations =
            $this->specializationModel->getAll();

        require 'views/doctors/edit.php';
    }

    /**
     * حفظ التعديلات
     */
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=doctors');
        }

        $id = (int) ($_POST['id'] ?? 0);

        $data = [

            'specialization_id' =>
                (int) ($_POST['specialization_id'] ?? 0),

            'bio' =>
                sanitize($_POST['bio'] ?? ''),

            'photo' => '',

            'consultation_fee' =>
                (float) ($_POST['consultation_fee'] ?? 0)

        ];

        $result =
            $this->doctorModel->update(
                $id,
                $data
            );

        if ($result) {
            $_SESSION['success'] =
                'تم تحديث الطبيب بنجاح';
        } else {
            $_SESSION['error'] =
                'فشل تحديث الطبيب';
        }

        redirect('index.php?page=doctors');
    }

    /**
     * حذف طبيب
     */
    public function delete()
    {
        $id = (int) ($_GET['id'] ?? 0);

        $result =
            $this->doctorModel->delete($id);

        if ($result) {
            $_SESSION['success'] =
                'تم حذف الطبيب بنجاح';
        } else {
            $_SESSION['error'] =
                'فشل حذف الطبيب';
        }

        redirect('index.php?page=doctors');
    }
}