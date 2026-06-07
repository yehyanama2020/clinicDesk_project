<?php

/**
 * موديل المستخدمين
 * ----------------
 * مسؤول عن:
 * - إضافة مستخدم
 * - تعديل مستخدم
 * - حذف مستخدم
 * - جلب مستخدم حسب ID
 * - جلب جميع المستخدمين
 * - حساب عدد المستخدمين
 */

class UserModel extends BaseModel
{
    /**
     * إضافة مستخدم جديد
     */
    public function create($data)
    {
        $sql = "
            INSERT INTO users
            (
                name,
                email,
                password,
                role,
                phone,
                avatar,
                is_active
            )
            VALUES
            (?, ?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->execute(
            $sql,
            'ssssssi',
            [
                $data['name'],
                $data['email'],
                $data['password'],
                $data['role'],
                $data['phone'],
                $data['avatar'],
                $data['is_active']
            ]
        );

        return $stmt->affected_rows > 0;
    }

    /**
     * تعديل مستخدم
     */
    public function update($id, $data)
    {
        $sql = "
            UPDATE users
            SET
                name = ?,
                email = ?,
                role = ?,
                phone = ?,
                avatar = ?,
                is_active = ?
            WHERE id = ?
        ";

        $stmt = $this->execute(
            $sql,
            'sssssii',
            [
                $data['name'],
                $data['email'],
                $data['role'],
                $data['phone'],
                $data['avatar'],
                $data['is_active'],
                $id
            ]
        );

        return $stmt->affected_rows >= 0;
    }

    /**
     * حذف مستخدم
     */
    public function delete($id)
    {
        $sql = "
            DELETE FROM users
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
     * جلب مستخدم حسب ID
     */
    public function findById($id)
    {
        $sql = "
            SELECT *
            FROM users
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
     * جلب جميع المستخدمين
     */
    public function getAll(
        $limit = 1000,
        $offset = 0
    ) {
        $sql = "
            SELECT *
            FROM users
            ORDER BY id DESC
            LIMIT ?
            OFFSET ?
        ";

        $stmt = $this->execute(
            $sql,
            'ii',
            [
                $limit,
                $offset
            ]
        );

        return $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * حساب عدد المستخدمين
     */
    public function count()
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM users
        ";

        $stmt = $this->execute($sql);

        $result = $stmt
            ->get_result()
            ->fetch_assoc();

        return (int) $result['total'];
    }

    /**
     * جلب المستخدمين حسب الدور
     */
    public function getByRole($role)
    {
        $sql = "
            SELECT *
            FROM users
            WHERE role = ?
            ORDER BY name ASC
        ";

        $stmt = $this->execute(
            $sql,
            's',
            [$role]
        );

        return $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);
    }
}