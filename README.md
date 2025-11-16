# Pro Mass Mailer GENZ v2.1

Single‑file PHP + JS mailer with a polished UI, robust validation, inline SVG favicon, and professional controls.

## What’s New

- Clean, multi‑line JavaScript formatting for readability (` GENZ_v2.1.php:261-764`).
- Persistent invalid email notifications that show the exact address (`GENZ_v2.1.php:667-696`, used in `GENZ_v2.1.php:567-631`).
- Robust email validation on save and before sending (`GENZ_v2.1.php:434-450`, `GENZ_v2.1.php:487-498`, `GENZ_v2.1.php:545-566`).
- Skip button appears on invalid recipient to continue sending the rest (`GENZ_v2.1.php:214`, `GENZ_v2.1.php:261`, `GENZ_v2.1.php:632-641`, `GENZ_v2.1.php:651-659`).
- Inline SVG favicon embedded in the document head (no external file) (`GENZ_v2.1.php:123`).
- Unicode‑safe Base64 helpers (`GENZ_v2.1.php:709-723`).
- Footer notes with script name and links (`GENZ_v2.1.php:259-275`).

## Features

- Subscriber management with duplicate removal and strict email validation
- CodeMirror campaign editor with preview modal
- Sender settings (From, Reply‑To, Subject) saved in `localStorage`
- Controlled send loop with Pause, Resume, and conditional Skip
- Status notifications with auto‑hide, and persistent for invalid emails
- Progress tracking and server health check panel

## Requirements

- PHP 7.4+ (tested with XAMPP on macOS)
- Apache/PHP to serve the directory


## Usage

- Open `GENZ_v2.1.php`.
- Configure `Settings` (From Name, From Email, Reply‑To, Subject).
- Add subscribers under `Subscribers` and click `Save`.
- Compose the email body under `Campaigns`, then `SAVE` or open `Preview`.
- Start sending from `Send`.

### Controls

- `Pause`: halts sending and shows `Resume` (or `Skip` when the last error was invalid recipient).
- `Resume`: continues sending from current position.
- `Skip`: appears when invalid recipient is detected; advances to the next email.

### Validation

- `isValidEmail` enforces format, prevents consecutive dots, leading/trailing dots, and invalid domain labels (`GENZ_v2.1.php:434-450`).
- Saving subscribers lists all invalid emails and blocks them from storage (`GENZ_v2.1.php:487-498`).
- Pre‑send validation stops sending when any invalid addresses are present (`GENZ_v2.1.php:545-566`).
- During sending, server invalid‑recipient responses persist and enable `Skip` (`GENZ_v2.1.php:567-631`, `GENZ_v2.1.php:632-641`, `GENZ_v2.1.php:651-659`).

## Data Persistence

- `massMailerSettings` — sender settings
- `massMailerSubscribers` — subscriber list
- `massMailerCampaign` — email body
- `massMailerFormData` — send form preferences

## Server Health

- Health check button shows server status and meta info (`GENZ_v2.1.php:228-240`, `GENZ_v2.1.php:306-314`).
- If “Server not configured for sending”, ensure `mail()` works or sendmail/SMTP is configured.

## Branding & Credits

- Script: Pro Mass Mailer GENZ v2.1
- Copyright © 2025 Mister Klio
- Notes footer and contact links visible in the UI (`GENZ_v2.1.php:256`).

## Contact

- GitHub: https://github.com/misterklio
- Telegram: https://t.me/Misterklio
