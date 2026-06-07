<?php

/**
 * ==================================
 * Users List View
 * ==================================
 * عرض جميع المستخدمين
 */

$pageTitle = 'إدارة المستخدمين';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="container-fluid mt-4">

    <h2>
        إدارة المستخدمين
    </h2>

    <?php require_once 'views/partials/alerts.php'; ?>

    <div class="mb-3">

        <a
            href="index.php?page=users&action=create"
            class="btn btn-success">

            إضافة مستخدم جديد

        </a>

    </div>

    <table class="table table-bordered table-striped">

        <thead>

            <tr>

                <th>ID</th>

                <th>الاسم</th>

                <th>البريد الإلكتروني</th>

                <th>الدور</th>

                <th>الهاتف</th>

                <th>الإجراءات</th>

            </tr>

        </thead>

        <tbody>

        <?php if (!empty($users)): ?>

            <?php foreach ($users as $user): ?>

                <tr>

                    <td>
                        <?= $user['id'] ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($user['name']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($user['email']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($user['role']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($user['phone']) ?>
                    </td>

                    <td>

                        <a
                            href="index.php?page=users&action=edit&id=<?= $user['id'] ?>"
                            class="btn btn-warning btn-sm">

                            تعديل

                        </a>

                        <a
                            href="index.php?page=users&action=delete&id=<?= $user['id'] ?>"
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

                    لا يوجد مستخدمون

                </td>

            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<?php
require_once 'views/partials/footer.php';
?>