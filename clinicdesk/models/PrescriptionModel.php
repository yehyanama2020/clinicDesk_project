<?php

/**
 * موديل الوصفات الطبية
 * --------------------
 * مسؤول عن:
 * - إضافة وصفة
 * - تعديل وصفة
 * - حذف وصفة
 * - جلب وصفة حسب ID
 * - جلب جميع الوصفات
 * - حساب عدد الوصفات
 */

class PrescriptionModel extends BaseModel
{
    /**
     * إضافة وصفة جديدة
     */
    public function create($data)
    {
        $sql = "
            INSERT INTO prescriptions
            (
                appointment_id,
                prescription_text,
                pdf_file
            )
            VALUES
            (?, ?, ?)
        ";

        $stmt = $this->execute(
            $sql,
            'iss',
            [
                $data['appointment_id'],
                $data['prescription_text'],
                $data['pdf_file']
            ]
        );

        return $stmt->affected_rows > 0;
    }

    /**
     * تعديل وصفة
     */
    public function update($id, $data)
    {
        $sql = "
            UPDATE prescriptions
            SET
                prescription_text = ?,
                pdf_file = ?
            WHERE id = ?
        ";

        $stmt = $this->execute(
            $sql,
            'ssi',
            [
                $data['prescription_text'],
                $data['pdf_file'],
                $id
            ]
        );

        return $stmt->affected_rows >= 0;
    }

    /**
     * حذف وصفة
     */
    public function delete($id)
    {
        $sql = "
            DELETE FROM prescriptions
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
     * جلب وصفة واحدة مع بيانات الموعد والطبيب والمريض
     */
    public function findById($id)
    {
        $sql = "
            SELECT
                p.*,

                patient.name AS patient_name,
                doctor_user.name AS doctor_name,

                a.appointment_date,
                a.appointment_time

            FROM prescriptions p

            INNER JOIN appointments a
                ON p.appointment_id = a.id

            INNER JOIN users patient
                ON a.patient_id = patient.id

            INNER JOIN doctors d
                ON a.doctor_id = d.id

            INNER JOIN users doctor_user
                ON d.user_id = doctor_user.id

            WHERE p.id = ?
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
     * جلب جميع الوصفات
     */
    public function getAll()
    {
        $sql = "
            SELECT
                p.*,

                patient.name AS patient_name,
                doctor_user.name AS doctor_name

            FROM prescriptions p

            INNER JOIN appointments a
                ON p.appointment_id = a.id

            INNER JOIN users patient
                ON a.patient_id = patient.id

            INNER JOIN doctors d
                ON a.doctor_id = d.id

            INNER JOIN users doctor_user
                ON d.user_id = doctor_user.id

            ORDER BY p.created_at DESC
        ";

        $stmt = $this->execute($sql);

        return $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * جلب الوصفات الخاصة بموعد معين
     */
    public function getByAppointment($appointmentId)
    {
        $sql = "
            SELECT *
            FROM prescriptions
            WHERE appointment_id = ?
        ";

        $stmt = $this->execute(
            $sql,
            'i',
            [$appointmentId]
        );

        return $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * حساب عدد الوصفات
     */
    public function count()
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM prescriptions
        ";

        $stmt = $this->execute($sql);

        $result = $stmt
            ->get_result()
            ->fetch_assoc();

        return (int)$result['total'];
    }
}