<div align="center">
  <img src="app_icon.png" alt="Auto SMS Forwarder Icon" width="96" height="96" />
  <h1>Auto SMS Forwarder</h1>
  <p><strong>Reliable Android SMS-to-Server &amp; Telegram Forwarder with Multi-Server Support, Smart Filters, and Trilingual UI</strong></p>

  <p>
    <a href="README.md"><strong>English</strong></a> ·
    <a href="README.fa.md">فارسی</a> ·
    <a href="README.ar.md">العربية</a>
  </p>

  <p>
    <code>Version 1.2.0</code> ·
    <code>Package: sms.mrjenabi.com</code> ·
    <code>Android 7.0 – 16 (API 24–36)</code> ·
    <code>Universal (arm64-v8a / armeabi-v7a / x86_64)</code>
  </p>
</div>

---

## Overview

**Auto SMS Forwarder** is a lightweight, privacy-focused Android application built with Flutter and native Kotlin (`BroadcastReceiver` + `WorkManager`). It automatically captures incoming SMS messages in the background and forwards them reliably to **up to 3 HTTP/HTTPS endpoints** and/or a **Telegram Bot**, with smart filtering, exponential-backoff retries, and full offline queuing.

---

## Key Features

- **Multi-Server Forwarding (Up to 3 Servers):** Send incoming SMS simultaneously to 1, 2, or 3 server endpoints. Each server has independent delivery tracking in the retry queue—if one server fails, retries only target the failed server without duplicating delivery to others.
- **Telegram Bot Integration:** Forward SMS directly to any Telegram user, group, or channel alongside your servers, with built-in token/chat ID validation and live test.
- **Smart Dual Filtering:**
  - **Allowed Senders Filter:** Match exact numbers, sender IDs, or prefixes.
  - **Text Keyword Filter:** Case-insensitive substring matching with Persian/Arabic character normalization and quick-add presets (`Deposit`, `Purchase`, `Payment`, `Transaction`, `Balance`, `OTP`).
  - **Live Filter Simulator:** Test sample sender &amp; message text before real SMS arrive.
- **Resilient Retry Queue &amp; Auto-Clean:**
  - Queues up to `200` messages and retries up to `8` times with exponential backoff (`30s` base) via Android `WorkManager` when network is connected.
  - Optional automatic queue pruning on filter changes and daily scheduled cleanup.
- **Privacy &amp; Security:**
  - All sensitive settings, tokens, and logs are stored using Android `EncryptedSharedPreferences` (`AES256-GCM`).
  - **HTTPS Enforcement:** Plain `http://` is permitted only on private/local networks (`localhost`, `10.x`, `172.16-31.x`, `192.168.x`); public endpoints require `https://`.
  - **App Lock:** 4–8 digit PIN or 3×3 Pattern lock with optional Biometric unlock, background auto-lock, lockout protection, screenshot blocking (`FLAG_SECURE`), and body masking.
- **Trilingual Interface:** Instant switching between **English** (`LTR`), **Persian** (`RTL` + Jalali calendar), and **Arabic** (`RTL`).
- **Logs &amp; Export:** Keeps the latest `100` forwarding/filtering events with search, status filtering, manual replay, and `.txt` export to `Downloads`.

---

## Screenshots &amp; Showcase

- **Video Showcase:** [`sms_forwarder_showcase.mp4`](sms_forwarder_showcase.mp4)

<p align="center">
  <img src="screen_1_status.png" width="22%" alt="Status Tab" />
  <img src="screen_3_report.png" width="22%" alt="Logs &amp; Queue Tab" />
  <img src="screen_4_filters.png" width="22%" alt="Filters Tab" />
  <img src="screen_6_settings.png" width="22%" alt="Settings Tab" />
</p>

---

## Server API Specification

When an SMS passes your filters, the app sends an HTTP `POST` request to each configured server URL with header `Content-Type: application/json; charset=utf-8` and the following JSON body:

```json
{
  "id": "sha1-hash-of-sender-body-ts",
  "secret": "your-configured-secret-key",
  "sender": "+989120000000",
  "body": "Message content here",
  "ts": 1734800000000,
  "source": "sms"
}
```

| Field | Type | Description |
| :--- | :--- | :--- |
| `id` | `string` | Unique SHA-1 message identifier (`sender\|body\|ts`). |
| `secret` | `string` | Secret key configured in the app (sent inside the JSON body, not in headers or URL). |
| `sender` | `string` | Originating phone number or sender ID. |
| `body` | `string` | Full SMS text. |
| `ts` | `number` | Unix timestamp in milliseconds. |
| `source` | `string` | `"sms"` for incoming SMS, `"manual"` for replayed logs, or `"test"` for connection tests. |

### Expected Server Response

Return HTTP `200` with JSON containing `"ok": true`:

```json
{"ok": true}
```

### Minimal PHP Example (`api.php`)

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

// Process $data['sender'], $data['body'], $data['ts'], $data['id']
echo json_encode(['ok' => true]);
```

---

## Android 15+ Setup Notes

If you install the APK outside Google Play (sideloading) on **Android 13–16**:

1. **Allow Restricted Settings:** Go to **Settings → Apps → Auto SMS Forwarder → ⋮ (top right) → Allow restricted settings**, then grant **SMS** permission.
2. **Unrestricted Battery:** Set **Battery** to **Unrestricted** and disable **Pause app activity if unused**.
3. **OEM Background Settings (Xiaomi / Samsung):** Enable **Autostart** if available so background workers are not delayed.

---

## Building from Source

```bash
# Analyze Dart code
flutter analyze

# Build Universal Release APK (armeabi-v7a, arm64-v8a, x86_64)
flutter build apk --release --no-tree-shake-icons --android-skip-build-dependency-validation

# Build Signed Google Play App Bundle (AAB)
flutter build appbundle --release --no-tree-shake-icons --android-skip-build-dependency-validation
```

---

## Developer

- **Designed &amp; Developed by:** [mrjenabi.com](https://mrjenabi.com)
- **Email:** [admin@mrjenabi.com](mailto:admin@mrjenabi.com)
