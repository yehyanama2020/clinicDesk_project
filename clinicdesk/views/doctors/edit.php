<?php

$pageTitle = 'تعديل طبيب';

require_once 'views/partials/header.php';
require_once 'views/partials/navbar.php';
require_once 'views/partials/sidebar.php';

?>

<div class="container-fluid mt-4">

    <h2>تعديل الطبيب</h2>

    <form
        method="POST"
        action="index.php?page=doctors&action=update">

        <input
            type="hidden"
            name="id"
            value="<?= $doctor['id'] ?>">

        <!-- التخصص -->

        <div class="mb-3">

            <label class="form-label">
                التخصص
            </label>

            <select
                name="specialization_id"
                class="form-select"
                required>

                <?php foreach ($specializations as $specialization): ?>

                    <option
                        value="<?= $specialization['id'] ?>"
                        <?= $doctor['specialization_id'] == $specialization['id'] ? 'selected' : '' ?>>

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
                rows="4"><?= htmlspecialchars($doctor['bio']) ?></textarea>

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
                value="<?= $doctor['consultation_fee'] ?>"
                required>

        </div>

        <button
            type="submit"
            class="btn btn-primary">

            حفظ التعديلات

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