<div dir="rtl" align="center">
  <img src="app_icon.png" alt="آیکون پیام‌رسان خودکار" width="96" height="96" />
  <h1>پیام‌رسان خودکار (Auto SMS Forwarder)</h1>
  <p><strong>اپلیکیشن اندرویدی ارسال خودکار پیامک به سرور و تلگرام با پشتیبانی از چند سرور، فیلتر هوشمند و رابط کاربری سه‌زبانه</strong></p>

  <p>
    <a href="README.md">English</a> ·
    <a href="README.fa.md"><strong>فارسی</strong></a> ·
    <a href="README.ar.md">العربية</a>
  </p>

  <p>
    <code>نسخه 1.2.0</code> ·
    <code>شناسه پکیج: sms.mrjenabi.com</code> ·
    <code>اندروید ۷.۰ تا ۱۶ (API 24–36)</code> ·
    <code>یونیورسال (arm64-v8a / armeabi-v7a / x86_64)</code>
  </p>
</div>

<div dir="rtl">

---

## معرفی

**پیام‌رسان خودکار** یک اپلیکیشن سبک و امن برای اندروید است که با Flutter و کاتلین نیتیو (`BroadcastReceiver` + `WorkManager`) ساخته شده است. این برنامه پیامک‌های ورودی را به‌صورت خودکار در پس‌زمینه دریافت کرده و به **حداکثر ۳ سرور HTTP/HTTPS هم‌زمان** و/یا **ربات تلگرام** ارسال می‌کند.

---

## امکانات اصلی

- **اتصال به حداکثر ۳ سرور هم‌زمان:** ارسال پیامک‌ها به ۱، ۲ یا ۳ سرور به‌صورت هم‌زمان؛ وضعیت ارسال برای هر سرور به‌طور جداگانه در صف انتظار پیگیری می‌شود تا در صورت خطای یکی از سرورها، تلاش مجدد فقط برای همان سرور انجام شود.
- **ارسال هم‌زمان به ربات تلگرام:** امکان ارسال پیامک‌ها به کاربر، گروه یا کانال تلگرام در کنار سرورها، با اعتبارسنجی توکن و `chat_id` و دکمهٔ تست آنی.
- **فیلتر دوگانهٔ هوشمند:**
  - **فیلتر فرستنده‌های مجاز:** تطبیق دقیق یا بر اساس پیشوند شماره/نام فرستنده.
  - **فیلتر متن پیامک:** جستجوی ساده بدون حساسیت به حروف بزرگ/کوچک، یکسان‌سازی حروف عربی و فارسی (`ي/ی`، `ك/ک`، نیم‌فاصله) و دکمه‌های افزودن سریع (`واریز`، `خرید`، `پرداخت`، `تراکنش`، `مانده`، `کد تایید`).
  - **تست زندهٔ فیلتر:** شبیه‌سازی فرستنده و متن نمونه پیش از دریافت پیامک واقعی.
- **صف ارسال مجدد و پاکسازی خودکار:**
  - نگهداری تا `۲۰۰` پیامک در صف و تلاش مجدد تا `۸` بار با تاخیر تصاعدی (`WorkManager`) پس از اتصال اینترنت.
  - پاکسازی خودکار پیامک‌های غیرمطابق هنگام تغییر فیلترها و زمان‌بندی روزانه.
- **حریم خصوصی و امنیت:**
  - ذخیره‌سازی رمزنگاری‌شده با `EncryptedSharedPreferences` (`AES256-GCM`).
  - **الزام HTTPS:** استفاده از `http://` فقط در شبکهٔ محلی مجاز است و برای دامنه‌های عمومی `https://` الزامی است.
  - **قفل برنامه:** پین ۴ تا ۸ رقمی یا الگو + ورود با اثر انگشت/چهره، قفل در پس‌زمینه، جلوگیری از اسکرین‌شات (`FLAG_SECURE`) و پوشاندن متن پیامک‌ها.
- **رابط کاربری سه‌زبانه:** تغییر آنی بین **فارسی** (راست‌به‌چپ + تاریخ جلالی)، **العربية** (راست‌به‌چپ) و **English** (چپ‌به‌راست).
- **گزارش و خروجی لاگ:** نگهداری `۱۰۰` رویداد آخر با جستجو، فیلتر وضعیت، ارسال مجدد دستی و خروجی فایل متنی در پوشهٔ `Downloads`.

---

## تصاویر و ویدیوی معرفی

- **ویدیوی معرفی:** [`sms_forwarder_showcase.mp4`](sms_forwarder_showcase.mp4)

<p align="center">
  <img src="screen_1_status.png" width="22%" alt="تب وضعیت" />
  <img src="screen_3_report.png" width="22%" alt="تب گزارش" />
  <img src="screen_4_filters.png" width="22%" alt="تب فیلترها" />
  <img src="screen_6_settings.png" width="22%" alt="تب تنظیمات" />
</p>

---

## مشخصات API سمت سرور

پس از عبور پیامک از فیلترها، برنامه یک درخواست `POST` با هدر `Content-Type: application/json; charset=utf-8` به آدرس `api.php` می‌فرستد و `secret` در بدنهٔ JSON (نه هدر و نه URL) ارسال می‌شود:

```json
{
  "id": "sha1-hash-of-sender-body-ts",
  "secret": "your-configured-secret-key",
  "sender": "+989120000000",
  "body": "متن پیامک",
  "ts": 1734800000000,
  "source": "sms"
}
```

| فیلد | نوع | توضیح |
| :--- | :--- | :--- |
| `id` | `string` | شناسهٔ یکتای SHA-1 پیامک (`sender\|body\|ts`). |
| `secret` | `string` | کلید امنیتی ثبت‌شده در تنظیمات برنامه. |
| `sender` | `string` | شماره یا نام ثبتی فرستنده. |
| `body` | `string` | متن کامل پیامک. |
| `ts` | `number` | زمان پیامک (Timestamp به میلی‌ثانیه). |
| `source` | `string` | `"sms"` برای پیامک ورودی، `"manual"` برای ارسال مجدد، `"test"` برای تست اتصال. |

### پاسخ مورد انتظار سرور

سرور باید کد وضعیت HTTP `200` و JSON زیر را برگرداند:

```json
{"ok": true}
```

### نمونهٔ سادهٔ PHP (`api.php`)

```php
<?php
header('Content-Type: application/json; charset=utf-8');

$EXPECTED_SECRET = 'your-secret-key';
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data) || ($data['secret'] ?? '') !== $EXPECTED_SECRET) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
    exit;
}

// پردازش $data['sender'], $data['body'], $data['ts'], $data['id']
echo json_encode(['ok' => true]);
```

---

## نکات راه‌اندازی در اندروید ۱۵ به بالا

در صورتی که فایل APK را خارج از گوگل‌پلی روی **اندروید ۱۳ تا ۱۶** نصب می‌کنید:

1. **آزادسازی تنظیمات محدودشده:** به **تنظیمات گوشی ← برنامه‌ها ← پیام‌رسان خودکار ← منوی سه‌نقطه (بالا) ← Allow restricted settings** بروید و سپس دسترسی **SMS** را فعال کنید.
2. **باتری بدون محدودیت:** در تنظیمات برنامه، مصرف باتری را روی **Unrestricted (بدون محدودیت)** بگذارید و گزینهٔ **Pause app activity if unused** را خاموش کنید.
3. **گوشی‌های شیائومی / سامسونگ:** گزینهٔ **Autostart (شروع خودکار)** را فعال کنید تا پردازش پس‌زمینه متوقف نشود.

---

## بیلد از سورس

```bash
# بررسی کد
flutter analyze

# ساخت فایل APK یونیورسال (armeabi-v7a, arm64-v8a, x86_64)
flutter build apk --release --no-tree-shake-icons --android-skip-build-dependency-validation

# ساخت فایل AAB امضاشده برای گوگل‌پلی
flutter build appbundle --release --no-tree-shake-icons --android-skip-build-dependency-validation
```

---

## طراح و توسعه‌دهنده

- **وب‌سایت:** [mrjenabi.com](https://mrjenabi.com)
- **ایمیل:** [admin@mrjenabi.com](mailto:admin@mrjenabi.com)

</div>
