<?php

/**
 * ==================================
 * Create Doctor View
 * ==================================
 * إضافة طبيب جديد
 */

$pageTitle = 'إضافة طبيب';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';
?>

<div class="container-fluid mt-4">

    <h2>
        إضافة طبيب جديد
    </h2>

    <form
        method="POST"
        action="index.php?page=doctors&action=store">

        <!-- المستخدم -->
        <div class="mb-3">

            <label class="form-label">
                الطبيب
            </label>

            <select
                name="user_id"
                class="form-select"
                required>

                <option value="">
                    اختر الطبيب
                </option>

                <?php foreach ($users as $user): ?>

                    <option value="<?= $user['id'] ?>">

                        <?= htmlspecialchars($user['name']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <!-- التخصص -->
        <div class="mb-3">

            <label class="form-label">
                التخصص
            </label>

            <select
                name="specialization_id"
                class="form-select"
                required>

                <option value="">
                    اختر التخصص
                </option>

                <?php foreach ($specializations as $specialization): ?>

                    <option
                        value="<?= $specialization['id'] ?>">

                        <?= htmlspecialchars($specialization['name']) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <!-- السيرة الذاتية -->
        <div class="mb-3">

            <label class="form-label">
                السيرة الذاتية
            </label>

            <textarea
                name="bio"
                class="form-control"
                rows="4"></textarea>

        </div>

        <!-- سعر الكشف -->
        <div class="mb-3">

            <label class="form-label">
                سعر الكشف
            </label>

            <input
                type="number"
                step="0.01"
                name="consultation_fee"
                class="form-control"
                required>

        </div>

        <!-- الأزرار -->
        <button
            type="submit"
            class="btn btn-success">

            حفظ الطبيب

        </button>

        <a
            href="index.php?page=doctors"
            class="btn btn-secondary">

            رجوع

        </a>

    </form>

</div>

<?php
require_once 'views/partials/footer.php';
?>