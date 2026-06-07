<?php
/**
 * ==================================
 * Sidebar Partial
 * ==================================
 * مسؤول عن:
 * - عرض القائمة الجانبية
 * - إظهار الروابط حسب صلاحية المستخدم
 */

// المستخدم الحالي
$currentUser = Auth::currentUser();

// الدور الحالي
$role = $currentUser['role'] ?? '';
?>

<div class="container-fluid">

    <div class="row">

        <div class="col-md-2 bg-light border-end min-vh-100">

            <h5 class="mt-3">
                القائمة
            </h5>

            <ul class="nav flex-column">

                <!-- لوحة التحكم -->
                <li class="nav-item">
                    <a
                        class="nav-link"
                        href="index.php?page=dashboard">

                        Dashboard

                    </a>
                </li>

                <?php if ($role === 'admin'): ?>

                    <!-- إدارة المستخدمين -->
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="index.php?page=users">

                            Users

                        </a>
                    </li>

                    <!-- الأطباء -->
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="index.php?page=doctors">

                            Doctors

                        </a>
                    </li>

                    <!-- المواعيد -->
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="index.php?page=appointments">

                            Appointments

                        </a>
                    </li>

                    <!-- التقارير -->
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="index.php?page=reports">

                            Reports

                        </a>
                    </li>

                <?php endif; ?>


                <?php if ($role === 'doctor'): ?>

                    <!-- ملف الطبيب -->
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="index.php?page=doctors">

                            Doctors

                        </a>
                    </li>

                    <!-- المواعيد -->
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="index.php?page=appointments">

                            Appointments

                        </a>
                    </li>

                    <!-- الوصفات -->
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="index.php?page=prescriptions">

                            Prescriptions

                        </a>
                    </li>

                <?php endif; ?>


                <?php if ($role === 'patient'): ?>

                    <!-- المواعيد -->
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="index.php?page=appointments">

                            Appointments

                        </a>
                    </li>

                    <!-- الوصفات -->
                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="index.php?page=prescriptions">

                            Prescriptions

                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

        <!-- بداية محتوى الصفحة -->
        <div class="col-md-10">