<?php

/**
 * ==================================
 * Doctors List View
 * ==================================
 * عرض جميع الأطباء
 */

$pageTitle = 'إدارة الأطباء';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="container-fluid mt-4">

    <h2>
        إدارة الأطباء
    </h2>

    <?php require_once 'views/partials/alerts.php'; ?>

    <div class="mb-3">

        <a
            href="index.php?page=doctors&action=create"
            class="btn btn-success">

            إضافة طبيب جديد

        </a>

    </div>

    <table class="table table-bordered table-striped">

        <thead>

            <tr>

                <th>ID</th>

                <th>User ID</th>

                <th>Specialization ID</th>

                <th>السيرة الذاتية</th>

                <th>سعر الكشف</th>

                <th>الإجراءات</th>

            </tr>

        </thead>

        <tbody>

        <?php if (!empty($doctors)): ?>

            <?php foreach ($doctors as $doctor): ?>

                <tr>

                    <td>
                        <?= $doctor['id'] ?>
                    </td>

                    <td>
                        <?= $doctor['user_id'] ?>
                    </td>

                    <td>
                        <?= $doctor['specialization_id'] ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($doctor['bio']) ?>
                    </td>

                    <td>
                        <?= $doctor['consultation_fee'] ?>
                    </td>

                    <td>

                        <a
                            href="index.php?page=doctors&action=edit&id=<?= $doctor['id'] ?>"
                            class="btn btn-warning btn-sm">

                            تعديل

                        </a>

                        <a
                            href="index.php?page=doctors&action=delete&id=<?= $doctor['id'] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('هل أنت متأكد من الحذف؟');">

                            حذف

                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>

                <td colspan="6" class="text-center">

                    لا يوجد أطباء

                </td>

            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<?php
require_once 'views/partials/footer.php';
?>