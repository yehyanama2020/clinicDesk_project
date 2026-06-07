<?php
/**
 * ==================================
 * Navbar Partial
 * ==================================
 * مسؤول عن:
 * - عرض اسم المشروع
 * - عرض اسم المستخدم الحالي
 * - زر تسجيل الخروج
 */

// جلب المستخدم الحالي
$currentUser = Auth::currentUser();
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container-fluid">

        <!-- اسم المشروع -->
        <a class="navbar-brand"
           href="index.php?page=dashboard">

            <?= APP_NAME ?>

        </a>

        <!-- الجهة اليمنى -->
        <div class="d-flex align-items-center">

            <?php if ($currentUser): ?>

                <span class="text-white me-3">

                    مرحبًا،
                    <?= htmlspecialchars($currentUser['name']) ?>

                </span>

                <a
                    href="index.php?page=auth&action=logout"
                    class="btn btn-sm btn-danger">

                    تسجيل الخروج

                </a>

            <?php endif; ?>

        </div>

    </div>

</nav>