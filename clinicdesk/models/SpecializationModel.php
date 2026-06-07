<?php

/**
 * موديل التخصصات الطبية
 * ---------------------
 * مسؤول عن:
 * - إضافة تخصص
 * - تعديل تخصص
 * - حذف تخصص
 * - جلب تخصص حسب ID
 * - جلب جميع التخصصات
 * - حساب عدد التخصصات
 */

class SpecializationModel extends BaseModel
{
    /**
     * إضافة تخصص جديد
     */
    public function create($name)
    {
        $sql = "
            INSERT INTO specializations
            (name)
            VALUES
            (?)
        ";

        $stmt = $this->execute(
            $sql,
            's',
            [$name]
        );

        return $stmt->affected_rows > 0;
    }

    /**
     * تعديل تخصص
     */
    public function update($id, $name)
    {
        $sql = "
            UPDATE specializations
            SET name = ?
            WHERE id = ?
        ";

        $stmt = $this->execute(
            $sql,
            'si',
            [
                $name,
                $id
            ]
        );

        return $stmt->affected_rows >= 0;
    }

    /**
     * حذف تخصص
     */
    public function delete($id)
    {
        $sql = "
            DELETE FROM specializations
            WHERE id = ?
        ";

        $stmt = $this->execute(
            $sql,
            'i',
            [$id]
        );

        return $stmt->affected_rows > 0;
    }

    /**
     * جلب تخصص حسب ID
     */
    public function findById($id)
    {
        $sql = "
            SELECT *
            FROM specializations
            WHERE id = ?
            LIMIT 1
        ";

        $stmt = $this->execute(
            $sql,
            'i',
            [$id]
        );

        return $stmt
            ->get_result()
            ->fetch_assoc();
    }

    /**
     * جلب جميع التخصصات
     */
    public function getAll()
    {
        $sql = "
            SELECT *
            FROM specializations
            ORDER BY name ASC
        ";

        $stmt = $this->execute($sql);

        return $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * حساب عدد التخصصات
     */
    public function count()
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM specializations
        ";

        $stmt = $this->execute($sql);

        $result = $stmt
            ->get_result()
            ->fetch_assoc();

        return (int)$result['total'];
    }
}