# Vaccination Booking System

A local academic prototype for registration, sign-in and saving sample appointment requests. It uses server-rendered **PHP** with **MySQL or MariaDB** (MySQLi), HTML and local CSS. It does not use Laravel or connect to any clinic. **Use fictional data only.**

## What the demo covers

- Register an account, sign in and sign out.
- Open the authenticated dashboard and booking form, and view your 10 latest saved demo requests.
- Store a booking linked to the signed-in account, with a sample name, phone, date, time and free-text resource.
- See confirmation after a successful submission. Refreshing the confirmation page does not resubmit the form.

Saving a request does not reserve actual inventory. This project does not model dose eligibility, enforce slot availability, process payments, or send reminders. The older admin experiments are excluded from the local demo router.

## Run locally

Use PHP 8.1+ with the `mysqli` extension, plus a running MySQL or MariaDB server and client. In an existing installation, use a new empty database rather than treating the schema as a migration. Do not point the demo at a shared or production database.

1. Clone this repository and open a terminal in its root.
2. Create a local database, then import the schema. Use your own local database account; the example assumes an account named `root` and prompts for its password.

   ```sh
   mysql -h 127.0.0.1 -u root -p -e "CREATE DATABASE IF NOT EXISTS vaccination_demo CHARACTER SET utf8mb4;"
   mysql -h 127.0.0.1 -u root -p vaccination_demo < database/schema.sql
   ```

3. Set the database name, then run the demo router. Set `VBS_DB_USER` and `VBS_DB_PASSWORD` in your local environment if your database setup requires them. Do not commit your password.

   ```sh
   export VBS_DB_NAME=vaccination_demo
   php -S 127.0.0.1:8000 demo-router.php
   ```

   PowerShell equivalent for the environment and server:

   ```powershell
   $env:VBS_DB_NAME = 'vaccination_demo'
   php -S 127.0.0.1:8000 demo-router.php
   ```

4. Open <http://127.0.0.1:8000/>. Registration is the starting page. Keep the server bound to localhost and use the router as shown, rather than serving the repository as a public web root.

| Environment variable | Default |
| --- | --- |
| `VBS_DB_HOST` | `127.0.0.1` |
| `VBS_DB_PORT` | `3306` |
| `VBS_DB_NAME` | `testdb` |
| `VBS_DB_USER` | `root` (legacy local development default) |
| `VBS_DB_PASSWORD` | Empty (legacy local development default) |

## Sample data and QA checklist

The schema intentionally ships without seeded accounts or bookings. Register `demo-user` with `demo@example.test` and choose a local-only test password. For a booking, try `Casey Sample`, `202-555-0100`, a future date, `10:00`, and `Demo Clinic A`. These are fictional values, not a clinical workflow.

- [ ] Open the home URL and reach registration. Register a new demo account, then sign in.
- [ ] Check that a duplicate username or email gives a readable error and that the sign-in link works on a case-sensitive filesystem.
- [ ] Leave a booking field blank and confirm the form rejects it. Then submit the sample booking and verify the success message.
- [ ] Refresh the success page. Check the local `bookings` table to verify that only one request was saved.
- [ ] Sign out and revisit the dashboard/booking page. They should redirect to sign-in.

The local demo UI does not require a CDN or frontend build. The demo is not production-ready, audited, or suitable for storing personal or medical information.

### Interface references and photograph

- Form questions and confirmation use ideas from the [GOV.UK Design System question-page pattern](https://design-system.service.gov.uk/patterns/question-pages/). The interface does not claim government or clinic affiliation or reuse that site's branding.
- The decorative writing-desk image is [“Person Writing on White Paper” by cottonbro studio](https://www.pexels.com/photo/person-writing-on-white-paper-4865537/), used under the [Pexels License](https://www.pexels.com/license/). The photo is resized and compressed as a locally served WebP. It does not show a patient, clinic, or real appointment.
- The calendar mark is original to this demo. Entry and confirmation motion is suppressed by the system's reduced-motion preference.

The header’s **Dark mode** button switches between the default light theme and solid plum dark mode. The preference is stored only in the current browser and is not linked to a demo account. Neither palette uses gradients.
