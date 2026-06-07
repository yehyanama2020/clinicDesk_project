<?php

/**
 * Controller المصادقة
 * -------------------
 * مسؤول عن:
 * - تسجيل الدخول
 * - تسجيل الخروج
 * - عرض صفحة Login
 */

class AuthController
{
    /**
     * الصفحة الافتراضية
     * تعرض نموذج تسجيل الدخول
     */
    public function index()
    {
        require_once 'views/auth/login.php';
    }

    /**
     * تنفيذ عملية تسجيل الدخول
     */
    public function login()
    {
        // السماح فقط بطلبات POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST')
        {
            redirect('index.php');
        }

        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // محاولة تسجيل الدخول
        if (Auth::login($email, $password))
        {
            redirect('index.php?page=dashboard');
        }

        $_SESSION['error'] = 'البريد الإلكتروني أو كلمة المرور غير صحيحة';

        redirect('index.php');
    }

    /**
     * تسجيل الخروج
     */
    public function logout()
    {
        Auth::logout();

        redirect('index.php');
    }
}