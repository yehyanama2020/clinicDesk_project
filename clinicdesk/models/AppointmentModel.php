<?php

/**
 * موديل المواعيد
 * ------------------
 * مسؤول عن إدارة مواعيد المرضى
 * وإجراء جميع العمليات على جدول appointments
 */

class AppointmentModel extends BaseModel
{
    /**
     * إنشاء موعد جديد
     */
    public function create($data)
    {
        $sql = "
            INSERT INTO appointments
            (
                patient_id,
                doctor_id,
                appointment_date,
                appointment_time,
                status,
                notes
            )
            VALUES
            (?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->execute(
            $sql,
            'iissss',
            [
                $data['patient_id'],
                $data['doctor_id'],
                $data['appointment_date'],
                $data['appointment_time'],
                $data['status'],
                $data['notes']
            ]
        );

        return $stmt->affected_rows > 0;
    }

    /**
     * تعديل موعد
     */
    public function update($id, $data)
    {
        $sql = "
            UPDATE appointments
            SET
                appointment_date = ?,
                appointment_time = ?,
                status = ?,
                notes = ?
            WHERE id = ?
        ";

        $stmt = $this->execute(
            $sql,
            'ssssi',
            [
                $data['appointment_date'],
                $data['appointment_time'],
                $data['status'],
                $data['notes'],
                $id
            ]
        );

        return $stmt->affected_rows >= 0;
    }

    /**
     * تعديل حالة الموعد فقط
     */
    public function updateStatus($id, $status)
    {
        $sql = "
            UPDATE appointments
            SET status = ?
            WHERE id = ?
        ";

        $stmt = $this->execute(
            $sql,
            'si',
            [
                $status,
                $id
            ]
        );

        return $stmt->affected_rows >= 0;
    }

    /**
     * حذف موعد
     */
    public function delete($id)
    {
        $sql = "
            DELETE FROM appointments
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
     * جلب موعد واحد مع اسم المريض والطبيب
     */
    public function findById($id)
    {
        $sql = "
            SELECT
                a.*,
                p.name AS patient_name,
                duser.name AS doctor_name
            FROM appointments a

            INNER JOIN users p
                ON a.patient_id = p.id

            INNER JOIN doctors d
                ON a.doctor_id = d.id

            INNER JOIN users duser
                ON d.user_id = duser.id

            WHERE a.id = ?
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
     * جلب جميع المواعيد
     */
    public function getAll()
    {
        $sql = "
            SELECT
                a.*,
                p.name AS patient_name,
                duser.name AS doctor_name

            FROM appointments a

            INNER JOIN users p
                ON a.patient_id = p.id

            INNER JOIN doctors d
                ON a.doctor_id = d.id

            INNER JOIN users duser
                ON d.user_id = duser.id

            ORDER BY
                a.appointment_date DESC,
                a.appointment_time DESC
        ";

        $stmt = $this->execute($sql);

        return $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * جلب مواعيد مريض معين
     */
    public function getByPatient($patientId)
    {
        $sql = "
            SELECT *
            FROM appointments
            WHERE patient_id = ?
            ORDER BY appointment_date DESC
        ";

        $stmt = $this->execute(
            $sql,
            'i',
            [$patientId]
        );

        return $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * جلب مواعيد طبيب معين
     */
    public function getByDoctor($doctorId)
    {
        $sql = "
            SELECT *
            FROM appointments
            WHERE doctor_id = ?
            ORDER BY appointment_date DESC
        ";

        $stmt = $this->execute(
            $sql,
            'i',
            [$doctorId]
        );

        return $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * عدد المواعيد
     */
    public function count()
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM appointments
        ";

        $stmt = $this->execute($sql);

        $result = $stmt
            ->get_result()
            ->fetch_assoc();

        return (int)$result['total'];
    }
}