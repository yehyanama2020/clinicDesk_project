<?php

/**
 * =====================================
 * Front Controller
 * =====================================
 * نقطة الدخول الرئيسية للمشروع
 * جميع الطلبات تمر من هنا
 */

// بدء الجلسة
session_start();

/**
 * تحميل ملفات الإعدادات الأساسية
 */
require_once 'config/config.php';
require_once 'config/database.php';

/**
 * تحميل ملفات Core
 */
require_once 'core/helpers.php';
require_once 'core/Database.php';
require_once 'core/Auth.php';
require_once 'core/CSRF.php';
require_once 'core/Paginator.php';

/**
 * تحديد الصفحة المطلوبة
 * إذا لم يتم إرسال page نعتبرها auth
 */
$page = $_GET['page'] ?? 'auth';

/**
 * تحديد العملية المطلوبة
 * إذا لم يتم إرسال action نعتبرها index
 */
$action = $_GET['action'] ?? 'index';

/**
 * نظام التوجيه البسيط Routing
 */
switch ($page) {
    case 'auth':

        require_once 'controllers/AuthController.php';

        $controller = new AuthController();

        break;

    case 'dashboard':

        require_once 'controllers/DashboardController.php';

        $controller = new DashboardController();

        break;

    case 'users':

        require_once 'controllers/UserController.php';

        $controller = new UserController();

        break;

    case 'doctors':

        require_once 'controllers/DoctorController.php';

        $controller = new DoctorController();

        break;

    case 'appointments':

        require_once 'controllers/AppointmentController.php';

        $controller = new AppointmentController();

        break;

    case 'prescriptions':

        require_once 'controllers/PrescriptionController.php';

        $controller = new PrescriptionController();

        break;

    case 'reports':

        require_once 'controllers/ReportController.php';

        $controller = new ReportController();

        break;

    default:

        require_once 'views/errors/404.php';

        exit;
}

/**
 * التأكد أن الدالة المطلوبة موجودة
 */
if (!method_exists($controller, $action)) {
    require_once 'views/errors/404.php';

    exit;
}

/**
 * تنفيذ الدالة المطلوبة
 */
$controller->$action();