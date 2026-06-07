<?php
/**
 * ==================================
 * Alerts Partial
 * ==================================
 * مسؤول عن عرض رسائل النجاح والخطأ
 * المخزنة داخل Session
 */
?>

<?php if (isset($_SESSION['success'])): ?>

    <div class="alert alert-success">

        <?= htmlspecialchars($_SESSION['success']) ?>

    </div>

    <?php unset($_SESSION['success']); ?>

<?php endif; ?>


<?php if (isset($_SESSION['error'])): ?>

    <div class="alert alert-danger">

        <?= htmlspecialchars($_SESSION['error']) ?>

    </div>

    <?php unset($_SESSION['error']); ?>

<?php endif; ?>


<?php if (isset($_SESSION['warning'])): ?>

    <div class="alert alert-warning">

        <?= htmlspecialchars($_SESSION['warning']) ?>

    </div>

    <?php unset($_SESSION['warning']); ?>

<?php endif; ?>


<?php if (isset($_SESSION['info'])): ?>

    <div class="alert alert-info">

        <?= htmlspecialchars($_SESSION['info']) ?>

    </div>

    <?php unset($_SESSION['info']); ?>

<?php endif; ?>