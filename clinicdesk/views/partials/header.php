<?php
/**
 * ==================================
 * Header Partial
 * ==================================
 * مسؤول عن:
 * - بداية صفحة HTML
 * - تحميل ملفات CSS
 * - إعدادات الصفحة الأساسية
 */

// عنوان الصفحة الافتراضي
$pageTitle = $pageTitle ?? APP_NAME;
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle) ?>
    </title>

    <!-- Bootstrap CSS -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- ملفات CSS الخاصة بالمشروع -->
    <style>

        body
        {
            background-color: #f4f6f9;
            font-family: Tahoma, Arial, sans-serif;
        }

        .content-wrapper
        {
            padding: 20px;
        }

    </style>

</head>

<body>