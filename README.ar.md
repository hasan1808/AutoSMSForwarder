<div dir="rtl" align="center">
  <img src="app_icon.png" alt="أيقونة مرسل الرسائل التلقائي" width="96" height="96" />
  <h1>مرسل الرسائل التلقائي (Auto SMS Forwarder)</h1>
  <p><strong>تطبيق أندرويد لتحويل الرسائل القصيرة تلقائياً إلى الخوادم وتيليجرام مع دعم متعدد الخوادم وفلاتر ذكية وواجهة ثلاثية اللغات</strong></p>

  <p>
    <a href="README.md">English</a> ·
    <a href="README.fa.md">فارسی</a> ·
    <a href="README.ar.md"><strong>العربية</strong></a>
  </p>

  <p>
    <code>الإصدار 1.2.0</code> ·
    <code>المعرف: sms.mrjenabi.com</code> ·
    <code>أندرويد 7.0 – 16 (API 24–36)</code> ·
    <code>شامل (arm64-v8a / armeabi-v7a / x86_64)</code>
  </p>
</div>

<div dir="rtl">

---

## نظرة عامة

**مرسل الرسائل التلقائي** هو تطبيق أندرويد خفيف وآمن مبني بتقنية Flutter و Kotlin الأصلي (`BroadcastReceiver` + `WorkManager`). يقوم باستلام الرسائل القصيرة الواردة تلقائياً في الخلفية وإرسالها إلى **ما يصل إلى 3 خوادم HTTP/HTTPS في وقت واحد** و/أو **بوت تيليجرام** مع قائمة انتظار وإعادة محاولة تلقائية.

---

## الميزات الرئيسية

- **دعم حتى 3 خوادم في وقت واحد:** إرسال الرسائل إلى 1 أو 2 أو 3 خوادم مع تتبع مستقل لحالة التسليم لكل خادم في قائمة الانتظار.
- **التكامل مع بوت تيليجرام:** تحويل الرسائل إلى أي مستخدم أو مجموعة أو قناة في تيليجرام بجانب الخوادم مع التحقق من الرمز ومعرف المحادثة واختبار الاتصال.
- **فلاتر مزدوجة ذكية:**
  - **فلتر المرسلين المسموح لهم:** مطابقة دقيقة أو حسب البادئة لرقم أو اسم المرسل.
  - **فلتر نص الرسالة:** مطابقة غير حساسة لحالة الأحرف مع توحيد الحروف العربية والفارسية وأزرار إضافة سريعة (`إيداع`، `شراء`، `دفع`، `معاملة`، `الرصيد`، `رمز التحقق`).
  - **محاكي الفلتر المباشر:** تجربة مرسل ونص قبل وصول رسائل حقيقية.
- **قائمة انتظار مرنة وتنظيف تلقائي:**
  - تخزين حتى `200` رسالة وإعادة المحاولة حتى `8` مرات بتأخير تصاعدي عبر `WorkManager` عند توفر الإنترنت.
  - تنظيف تلقائي للرسائل غير المطابقة عند تغيير الفلاتر أو وفق جدول يومي.
- **الخصوصية والأمان:**
  - تشفير جميع الإعدادات والسجلات عبر `EncryptedSharedPreferences` (`AES256-GCM`).
  - **إلزامية HTTPS:** يُسمح بـ `http://` في الشبكات المحلية فقط، ويجب استخدام `https://` للنطاقات العامة.
  - **قفل التطبيق:** رمز PIN (4-8 أرقام) أو نمط 3×3 مع دعم البصمة/الوجه، القفل في الخلفية، منع لقطات الشاشة (`FLAG_SECURE`)، وإخفاء نصوص الرسائل.
- **واجهة ثلاثية اللغات:** التبديل الفوري بين **العربية** (`RTL`)، **الفارسية** (`RTL`)، و**الإنجليزية** (`LTR`).
- **السجلات والتصدير:** حفظ آخر `100` حدث مع البحث، التصفية، إعادة الإرسال اليدوي، وتصدير ملف `.txt` إلى مجلد التنزيلات.

---

## لقطات الشاشة والفيديو التعريفي

- **فيديو تعريفي:** [`sms_forwarder_showcase.mp4`](sms_forwarder_showcase.mp4)

<p align="center">
  <img src="screen_1_status.png" width="22%" alt="تبويب الحالة" />
  <img src="screen_3_report.png" width="22%" alt="تبويب السجل" />
  <img src="screen_4_filters.png" width="22%" alt="تبويب الفلاتر" />
  <img src="screen_6_settings.png" width="22%" alt="تبويب الإعدادات" />
</p>

---

## مواصفات واجهة برمجة الخادم (API)

عند مرور الرسالة من الفلاتر، يرسل التطبيق طلب `POST` مع الترويسة `Content-Type: application/json; charset=utf-8` ويتم إرسال **`secret` داخل جسم JSON** (وليس في الترويسة أو الرابط):

```json
{
  "id": "sha1-hash-of-sender-body-ts",
  "secret": "your-configured-secret-key",
  "sender": "+989120000000",
  "body": "نص الرسالة هنا",
  "ts": 1734800000000,
  "source": "sms"
}
```

| الحقل | النوع | الوصف |
| :--- | :--- | :--- |
| `id` | `string` | معرف SHA-1 فريد للرسالة (`sender\|body\|ts`). |
| `secret` | `string` | المفتاح السري المحفوظ في إعدادات التطبيق. |
| `sender` | `string` | رقم أو اسم المرسل. |
| `body` | `string` | النص الكامل للرسالة. |
| `ts` | `number` | الطابع الزمني بالملي ثانية. |
| `source` | `string` | `"sms"` للرسائل الواردة، `"manual"` لإعادة الإرسال، `"test"` لاختبار الاتصال. |

### الاستجابة المتوقعة من الخادم

يجب أن يرد الخادم برمز HTTP `200` وبيانات JSON التالية:

```json
{"ok": true}
```

### مثال PHP مبسط (`api.php`)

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

// معالجة $data['sender'], $data['body'], $data['ts'], $data['id']
echo json_encode(['ok' => true]);
```

---

## ملاحظات الإعداد على أندرويد 15+

عند تثبيت ملف APK من خارج متجر Google Play على **أندرويد 13–16**:

1. **السماح بالإعدادات المقيدة:** انتقل إلى **الإعدادات ← التطبيقات ← مرسل الرسائل التلقائي ← القائمة (⋮) ← السماح بالإعدادات المقيدة (Allow restricted settings)** ثم فعّل إذن **الرسائل القصيرة (SMS)**.
2. **البطارية بدون قيود:** اجعل وضع البطارية **غير مقيد (Unrestricted)** وعطّل **إيقاف نشاط التطبيق عند عدم الاستخدام**.
3. **أجهزة Xiaomi / Samsung:** فعّل خيار **التشغيل التلقائي (Autostart)** لضمان عدم توقف الخدمة في الخلفية.

---

## البناء من المصدر

```bash
# فحص الكود
flutter analyze

# بناء ملف APK شامل (armeabi-v7a, arm64-v8a, x86_64)
flutter build apk --release --no-tree-shake-icons --android-skip-build-dependency-validation

# بناء ملف AAB موقع لمتجر Google Play
flutter build appbundle --release --no-tree-shake-icons --android-skip-build-dependency-validation
```

---

## التصميم والتطوير

- **الموقع الإلكتروني:** [mrjenabi.com](https://mrjenabi.com)
- **البريد الإلكتروني:** [admin@mrjenabi.com](mailto:admin@mrjenabi.com)

</div>
