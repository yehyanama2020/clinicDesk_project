<?php

/**
 * كلاس المصادقة والصلاحيات
 * ------------------------
 * مسؤول عن:
 * - تسجيل الدخول
 * - تسجيل الخروج
 * - التحقق من الجلسة
 * - إرجاع المستخدم الحالي
 * - التحقق من الصلاحيات
 */

class Auth
{
    /**
     * بدء الجلسة إذا لم تكن موجودة
     */
    private static function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    /**
     * تسجيل دخول المستخدم
     */

    public static function login($email, $password)
    {
        self::startSession();

        $db = Database::getInstance()->getConnection();

        $sql = "
    SELECT *
    FROM users
    WHERE email = ?
    AND is_active = 1
    LIMIT 1
";

        $stmt = $db->prepare($sql);

        $stmt->bind_param('s', $email);

        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows !== 1) {
            return false;
        }

        $user = $result->fetch_assoc();

        if (
            !password_verify(
                trim($password),
                trim($user['password'])
            )
        ) {
            return false;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        return true;

    }
    /**
     * تسجيل خروج المستخدم
     *
     * @return void
     */
    public static function logout()
    {
        self::startSession();

        $_SESSION = [];

        session_destroy();
    }

    /**
     * التحقق من وجود مستخدم مسجل دخول
     *
     * @return bool
     */
    public static function check()
    {
        self::startSession();

        return isset($_SESSION['user']);
    }

    /**
     * إرجاع بيانات المستخدم الحالي
     *
     * @return array|null
     */
    public static function currentUser()
    {
        self::startSession();

        return $_SESSION['user'] ?? null;
    }

    /**
     * التحقق من صلاحية المستخدم
     *
     * @param string|array $roles
     * @return void
     */
    public static function requireRole($roles)
    {
        self::startSession();

        if (!self::check()) {
            die('403 - Access Denied');
        }

        $roles = (array) $roles;

        if (!in_array($_SESSION['user']['role'], $roles)) {
            die('403 - Access Denied');
        }
    }
}