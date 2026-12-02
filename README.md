# Scantray

Scantray logs a scanned page: the title, the page count, and where the file went.

![List of Document Scanner records in Scantray](docs/screenshots/list.svg)

![New Scans form in Scantray](docs/screenshots/form.svg)

![Pocket view of Scantray](docs/screenshots/pocket.svg)

Scantray is the Document Scanner for a person in Chattogram. The only working list in the admin is **Scans**. Records live in `scan_docs`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Scantray when they need title written down before the day moves on. Scantray logs a scanned page: the title, the page count, and where the file went. The city on the home page is Chattogram because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Scans, and add a row. Each row is one document scanner entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Scantray screens, not a shared mock. The list shows saved rows. The form shows a new scans entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Title, Pages, Filed to, Readable.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `title` | string | free value |
| Pages | `pages` | int | free value |
| Filed to | `filed_to` | string | free value |
| Readable | `readable` | bool | free value |

- **Title** (`title`) is the string a person fills when they are working in Scantray. On the Scans screen it is not optional decoration. Example: Title 1.
- **Pages** (`pages`) is the int a person fills when they are working in Scantray. On the Scans screen it is not optional decoration. Example: 3.
- **Filed to** (`filed_to`) is the string a person fills when they are working in Scantray. On the Scans screen it is not optional decoration. Example: Filed to 1.
- **Readable** (`readable`) is the bool a person fills when they are working in Scantray. On the Scans screen it is not optional decoration. Example: yes.

## A worked week

| Title | Pages | Filed to | Readable |
| --- | --- | --- | --- |
| Title 1 | 3 | Filed to 1 | yes |
| Title 2 | 7 | Filed to 2 | no |
| Title 3 | 11 | Filed to 3 | yes |

Read the first row as a real entry a person in Chattogram would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many scans rows exist.
3. Open **Scans**.
4. Create a row. Start with **Title**.
5. Fill Pages, Filed to, Readable.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Scantray does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on document scanner.

## Road ahead

- Export the `scan_docs` table when a person asks for their own copy.
- Remind Chattogram users the day before a dated **Pages** falls due.
- Let two people share one Scantray login without overwriting each other's last edit.
- Add a quiet weekly email that lists open scans rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

