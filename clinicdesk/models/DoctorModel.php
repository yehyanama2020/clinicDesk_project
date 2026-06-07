<?php

/**
 * موديل الأطباء
 * -------------
 * مسؤول عن:
 * - إضافة طبيب
 * - تعديل بيانات طبيب
 * - حذف طبيب
 * - جلب طبيب حسب ID
 * - جلب جميع الأطباء
 * - حساب عدد الأطباء
 */

class DoctorModel extends BaseModel
{
    /**
     * إضافة طبيب جديد
     */
    public function create($data)
    {
        $sql = "
            INSERT INTO doctors
            (
                user_id,
                specialization_id,
                bio,
                photo,
                consultation_fee
            )
            VALUES
            (?, ?, ?, ?, ?)
        ";

        $stmt = $this->execute(
            $sql,
            'iissd',
            [
                $data['user_id'],
                $data['specialization_id'],
                $data['bio'],
                $data['photo'],
                $data['consultation_fee']
            ]
        );

        return $stmt->affected_rows > 0;
    }

    /**
     * تعديل طبيب
     */
    public function update($id, $data)
    {
        $sql = "
            UPDATE doctors
            SET
                specialization_id = ?,
                bio = ?,
                photo = ?,
                consultation_fee = ?
            WHERE id = ?
        ";

        $stmt = $this->execute(
            $sql,
            'issdi',
            [
                $data['specialization_id'],
                $data['bio'],
                $data['photo'],
                $data['consultation_fee'],
                $id
            ]
        );

        return $stmt->affected_rows >= 0;
    }

    /**
     * حذف طبيب
     */
    public function delete($id)
    {
        $sql = "
            DELETE FROM doctors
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
     * جلب طبيب واحد مع بيانات المستخدم والتخصص
     */
    public function findById($id)
    {
        $sql = "
            SELECT
                d.*,
                u.name,
                u.email,
                u.phone,
                s.name AS specialization_name
            FROM doctors d
            INNER JOIN users u
                ON d.user_id = u.id
            INNER JOIN specializations s
                ON d.specialization_id = s.id
            WHERE d.id = ?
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
     * جلب جميع الأطباء
     */
    public function getAll(
        $limit = 1000,
        $offset = 0
    ) {
        $sql = "
            SELECT
                d.*,
                u.name,
                u.email,
                u.phone,
                s.name AS specialization_name
            FROM doctors d
            INNER JOIN users u
                ON d.user_id = u.id
            INNER JOIN specializations s
                ON d.specialization_id = s.id
            ORDER BY u.name ASC
        ";

        $stmt = $this->execute($sql);

        return $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * حساب عدد الأطباء
     */
    public function count()
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM doctors
        ";

        $stmt = $this->execute($sql);

        $result = $stmt
            ->get_result()
            ->fetch_assoc();

        return (int) $result['total'];
    }
}