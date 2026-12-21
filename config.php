<?php
/**
 * تنظیمات سرور دریافت پیامک (پیام‌رسان خودکار / Auto SMS Forwarder)
 * مقدار SECRET_KEY باید دقیقاً با «کلید امنیتی (secret)» داخل اپلیکیشن یکی باشد.
 */
define('SMS_SECRET_KEY', 'CHANGE_THIS_TO_YOUR_APP_SECRET');
define('SMS_STORAGE_FILE', __DIR__ . '/messages.json');
define('SMS_MAX_STORED', 500);
