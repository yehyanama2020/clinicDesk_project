<?php

/**
 * ==================================
 * Dashboard Controller
 * ==================================
 * مسؤول عن:
 * - عرض لوحة التحكم المناسبة
 *   حسب دور المستخدم
 */

class DashboardController
{
    /**
     * الصفحة الرئيسية للوحة التحكم
     */
    public function index()
    {
        // التأكد من تسجيل الدخول
        if (!Auth::check())
        {
            redirect('index.php');
        }

        // المستخدم الحالي
        $user = Auth::currentUser();

        // الدور الحالي
        $role = $user['role'];

        switch ($role)
        {
            case 'admin':

                require_once 'views/dashboard/admin.php';

                break;

            case 'doctor':

                require_once 'views/dashboard/doctor.php';

                break;

            case 'patient':

                require_once 'views/dashboard/patient.php';

                break;

            default:

                require_once 'views/errors/403.php';

                break;
        }
    }
}