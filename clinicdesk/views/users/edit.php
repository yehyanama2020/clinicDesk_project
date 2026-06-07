<?php

/**
 * ==================================
 * Edit User View
 * ==================================
 * تعديل بيانات مستخدم موجود
 */

$pageTitle = 'تعديل مستخدم';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="container-fluid mt-4">

    <h2>
        تعديل المستخدم
    </h2>

    <form
        method="POST"
        action="index.php?page=users&action=update">

        <!-- معرف المستخدم -->
        <input
            type="hidden"
            name="id"
            value="<?= $user['id'] ?>">

        <!-- الاسم -->
        <div class="mb-3">

            <label class="form-label">
                الاسم
            </label>

            <input
                type="text"
                name="name"
                class="form-control"
                value="<?= htmlspecialchars($user['name']) ?>"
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
                value="<?= htmlspecialchars($user['email']) ?>"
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

                <option
                    value="admin"
                    <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                    Admin
                </option>

                <option
                    value="doctor"
                    <?= $user['role'] === 'doctor' ? 'selected' : '' ?>>
                    Doctor
                </option>

                <option
                    value="patient"
                    <?= $user['role'] === 'patient' ? 'selected' : '' ?>>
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
                class="form-control"
                value="<?= htmlspecialchars($user['phone']) ?>">

        </div>

        <!-- الأزرار -->
        <button
            type="submit"
            class="btn btn-primary">

            حفظ التعديلات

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