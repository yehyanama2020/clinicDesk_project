<?php

/**
 * كلاس الحماية من هجمات CSRF
 * --------------------------
 * مسؤول عن:
 * - إنشاء Token آمن
 * - التحقق من صحة Token
 */

class CSRF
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
     * إنشاء Token جديد أو إرجاع الموجود
     *
     * @return string
     */
    public static function generateToken()
    {
        self::startSession();

        if (!isset($_SESSION['csrf_token'])) {

            $_SESSION['csrf_token'] = bin2hex(
                random_bytes(32)
            );
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * التحقق من صحة Token
     *
     * @param string $token
     * @return bool
     */
    public static function validateToken($token)
    {
        self::startSession();

        if (
            !isset($_SESSION['csrf_token'])
        ) {
            return false;
        }

        return hash_equals(
            $_SESSION['csrf_token'],
            $token
        );
    }
}