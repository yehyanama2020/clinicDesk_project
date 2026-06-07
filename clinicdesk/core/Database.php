<?php

/**
 * كلاس قاعدة البيانات
 * -------------------
 * مسؤول عن:
 * - إنشاء الاتصال بقاعدة البيانات
 * - تطبيق Singleton Pattern
 * - تنفيذ الاستعلامات
 * - إرجاع كائن الاتصال
 */

class Database
{
    /**
     * تخزين النسخة الوحيدة من الكلاس
     */
    private static $instance = null;

    /**
     * تخزين كائن الاتصال بقاعدة البيانات
     */
    private $connection;

    /**
     * Constructor خاص لمنع إنشاء كائنات جديدة مباشرة
     */
    private function __construct()
    {
        $this->connection = new mysqli(
            DB_HOST,
            DB_USER,
            DB_PASS,
            DB_NAME
        );

        // التحقق من نجاح الاتصال
        if ($this->connection->connect_error) {
            die(
                'Database Connection Failed: ' .
                $this->connection->connect_error
            );
        }

        // ضبط الترميز على UTF-8
        $this->connection->set_charset('utf8mb4');
    }

    /**
     * منع استنساخ الكائن
     */
    private function __clone()
    {
    }

    /**
     * منع فك التسلسل
     */
    public function __wakeup()
    {
        throw new Exception(
            "Cannot unserialize singleton"
        );
    }

    /**
     * إرجاع النسخة الوحيدة من الكلاس
     *
     * @return Database
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * إرجاع كائن الاتصال
     *
     * @return mysqli
     */
    public function getConnection()
    {
        return $this->connection;
    }

    /**
     * تنفيذ استعلام SQL وإرجاع النتيجة
     *
     * @param string $sql
     * @return mysqli_result|bool
     */
    public function query($sql)
    {
        return $this->connection->query($sql);
    }
}