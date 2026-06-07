<?php

/**
 * Application Configuration
 */

define('APP_NAME', 'ClinicDesk');

define('BASE_URL', 'http://localhost/clinicdesk');

define('ITEMS_PER_PAGE', 10);

define('MAX_AVATAR_SIZE', 1024 * 1024);

define('MAX_PDF_SIZE', 5 * 1024 * 1024);

define('ALLOWED_IMAGE_TYPES', [
    'image/jpeg',
    'image/png'
]);

define('ALLOWED_PDF_TYPES', [
    'application/pdf'
]);

date_default_timezone_set('Asia/Gaza');