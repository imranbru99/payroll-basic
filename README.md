# Payrun

Payrun is a pay date, the headcount, the total, and whether it was sent.

![List of Payroll Basic records in Payrun](docs/screenshots/list.svg)

![New Payroll form in Payrun](docs/screenshots/form.svg)

![Pocket view of Payrun](docs/screenshots/pocket.svg)

Payrun is the Payroll Basic for a person in Dhaka. The only working list in the admin is **Payroll**. Records live in `pay_runs`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Payrun when they need pay date written down before the day moves on. Payrun is a pay date, the headcount, the total, and whether it was sent. The city on the home page is Dhaka because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Payroll, and add a row. Each row is one payroll basic entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Payrun screens, not a shared mock. The list shows saved rows. The form shows a new payroll entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Pay date, Headcount, Total, Sent.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Pay date | `pay_date` | date | free value |
| Headcount | `headcount` | int | free value |
| Total | `total` | decimal | free value |
| Sent | `sent` | bool | free value |

- **Pay date** (`pay_date`) is the date a person fills when they are working in Payrun. On the Payroll screen it is not optional decoration. Example: 2026-12-02.
- **Headcount** (`headcount`) is the int a person fills when they are working in Payrun. On the Payroll screen it is not optional decoration. Example: 3.
- **Total** (`total`) is the decimal a person fills when they are working in Payrun. On the Payroll screen it is not optional decoration. Example: 18.50.
- **Sent** (`sent`) is the bool a person fills when they are working in Payrun. On the Payroll screen it is not optional decoration. Example: yes.

## A worked week

| Pay date | Headcount | Total | Sent |
| --- | --- | --- | --- |
| 2026-12-02 | 3 | 18.50 | yes |
| 2026-12-03 | 7 | 36.50 | no |
| 2026-12-04 | 11 | 54.50 | yes |

Read the first row as a real entry a person in Dhaka would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many payroll rows exist.
3. Open **Payroll**.
4. Create a row. Start with **Pay date**.
5. Fill Headcount, Total, Sent.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Payrun does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on payroll basic.

## Road ahead

- Export the `pay_runs` table when a person asks for their own copy.
- Remind Dhaka users the day before a dated **Headcount** falls due.
- Let two people share one Payrun login without overwriting each other's last edit.
- Add a quiet weekly email that lists open payroll rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

