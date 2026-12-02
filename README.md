# Streakmark

Streakmark stores the current streak, the best streak, and the last day you showed up.

![List of Streak Tracker records in Streakmark](docs/screenshots/list.svg)

![New Streaks form in Streakmark](docs/screenshots/form.svg)

![Pocket view of Streakmark](docs/screenshots/pocket.svg)

Streakmark is the Streak Tracker for a person in Valencia. The only working list in the admin is **Streaks**. Records live in `streaks`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Streakmark when they need name written down before the day moves on. Streakmark stores the current streak, the best streak, and the last day you showed up. The city on the home page is Valencia because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Streaks, and add a row. Each row is one streak tracker entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Streakmark screens, not a shared mock. The list shows saved rows. The form shows a new streaks entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Name, Current, Best, Last day.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Name | `name` | string | free value |
| Current | `current` | int | free value |
| Best | `best` | int | free value |
| Last day | `last_on` | date | free value |

- **Name** (`name`) is the string a person fills when they are working in Streakmark. On the Streaks screen it is not optional decoration. Example: Name 1.
- **Current** (`current`) is the int a person fills when they are working in Streakmark. On the Streaks screen it is not optional decoration. Example: 3.
- **Best** (`best`) is the int a person fills when they are working in Streakmark. On the Streaks screen it is not optional decoration. Example: 3.
- **Last day** (`last_on`) is the date a person fills when they are working in Streakmark. On the Streaks screen it is not optional decoration. Example: 2026-12-02.

## Three saved records

| Name | Current | Best | Last day |
| --- | --- | --- | --- |
| Name 1 | 3 | 3 | 2026-12-02 |
| Name 2 | 7 | 7 | 2026-12-03 |
| Name 3 | 11 | 11 | 2026-12-04 |

Read the first row as a real entry a person in Valencia would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many streaks rows exist.
3. Open **Streaks**.
4. Create a row. Start with **Name**.
5. Fill Current, Best, Last day.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Streakmark does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on streak tracker.

## What ships next

- Export the `streaks` table when a person asks for their own copy.
- Remind Valencia users the day before a dated **Current** falls due.
- Let two people share one Streakmark login without overwriting each other's last edit.
- Add a quiet weekly email that lists open streaks rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

