<?php

/**
 * ==================================
 * Create User View
 * ==================================
 * عرض نموذج إضافة مستخدم جديد
 */

$pageTitle = 'إضافة مستخدم';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="container-fluid mt-4">

    <h2>
        إضافة مستخدم جديد
    </h2>

    <form
        method="POST"
        action="index.php?page=users&action=store">

        <!-- الاسم -->
        <div class="mb-3">

            <label class="form-label">
                الاسم
            </label>

            <input
                type="text"
                name="name"
                class="form-control"
                required>

        </div>

        <!-- البريد الإلكتروني -->
        <div class="mb-3">

            <label class="form-label">
                البريد الإلكتروني
            </label>

            <input
                type="email"
                name="email"
                class="form-control"
                required>

        </div>

        <!-- كلمة المرور -->
        <div class="mb-3">

            <label class="form-label">
                كلمة المرور
            </label>

            <input
                type="password"
                name="password"
                class="form-control"
                required>

        </div>

        <!-- الدور -->
        <div class="mb-3">

            <label class="form-label">
                الدور
            </label>

            <select
                name="role"
                class="form-select">

                <option value="admin">
                    Admin
                </option>

                <option value="doctor">
                    Doctor
                </option>

                <option value="patient" selected>
                    Patient
                </option>

            </select>

        </div>

        <!-- الهاتف -->
        <div class="mb-3">

            <label class="form-label">
                رقم الهاتف
            </label>

            <input
                type="text"
                name="phone"
                class="form-control">

        </div>

        <!-- الأزرار -->
        <button
            type="submit"
            class="btn btn-success">

            حفظ المستخدم

        </button>

        <a
            href="index.php?page=users"
            class="btn btn-secondary">

            رجوع

        </a>

    </form>

</div>

<?php
require_once 'views/partials/footer.php';
?>