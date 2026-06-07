<?php

/**
 * الكلاس الأساسي لجميع Models
 * ---------------------------
 * مسؤول عن:
 * - توفير الاتصال بقاعدة البيانات
 * - تنفيذ Prepared Statements
 * - مشاركة الوظائف المشتركة بين جميع Models
 */

abstract class BaseModel
{
    /**
     * كائن الاتصال بقاعدة البيانات
     */
    protected $db;

    /**
     * الحصول على الاتصال عند إنشاء أي Model
     */
    public function __construct()
    {
        $this->db = Database::getInstance()
                            ->getConnection();
    }

    /**
     * تنفيذ Prepared Statement
     *
     * @param string $sql
     * @param string $types
     * @param array $params
     *
     * @return mysqli_stmt
     */
    protected function execute(
        $sql,
        $types = '',
        $params = []
    ) {
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            die(
                'SQL Prepare Error: ' .
                $this->db->error
            );
        }

        // ربط القيم إذا كانت موجودة
        if (!empty($params)) {

            $stmt->bind_param(
                $types,
                ...$params
            );
        }

        $stmt->execute();

        return $stmt;
    }
}