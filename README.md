# Manyhours

Manyhours stores the prayer or worship hours a household needs for one date, each row named by its tradition and its method.

![List in Manyhours](docs/screenshots/list.svg)

![Form in Manyhours](docs/screenshots/form.svg)

![Pocket view of Manyhours](docs/screenshots/pocket.svg)

Manyhours is a Multi-faith desk for **Prayer Times Multi Faith**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Hours** and **Circle**.

## The practice

The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition's own calendar beside the Gregorian date.

In Manyhours, that week is not a banner. You open **Hours** and write **Sheet** while the date is still true. Manyhours stores the prayer or worship hours a household needs for one date, each row named by its tradition and its method.

## Visuals

The three pictures are this product. The list shows saved hours rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Sheet | `sheet_label` | string | written by the steward |
| Date | `for_date` | date | written by the steward |
| Tradition | `tradition` | string | written by the steward |
| Method or city | `method_name` | string | written by the steward |
| Hours | `hours_text` | string | written by the steward |
| Verified locally | `verified` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Sheet.** On the Hours form this is the string a steward fills for Manyhours. A saved example from the seeder looks like: Sheet 1.

**Date.** On the Hours form this is the date a steward fills for Manyhours. A saved example from the seeder looks like: 2026-12-02.

**Tradition.** On the Hours form this is the string a steward fills for Manyhours. A saved example from the seeder looks like: Tradition 1.

**Method or city.** On the Hours form this is the string a steward fills for Manyhours. A saved example from the seeder looks like: Method or city 1.

**Hours.** On the Hours form this is the string a steward fills for Manyhours. A saved example from the seeder looks like: Hours 1.

**Verified locally.** On the Hours form this is the bool a steward fills for Manyhours. A saved example from the seeder looks like: yes.

**Note.** On the Hours form this is the text a steward fills for Manyhours. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Sheet | Date | Tradition | Method or city | Hours | Verified locally | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Sheet 1 | 2026-12-02 | Tradition 1 | Method or city 1 | Hours 1 | yes | Notes for note on record 1. |
| Sheet 2 | 2026-12-03 | Tradition 2 | Method or city 2 | Hours 2 | no | Notes for note on record 2. |
| Sheet 3 | 2026-12-04 | Tradition 3 | Method or city 3 | Hours 3 | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Circle** keeps the people around the practice: name, role, community, a way to reach them, whether they are active, and a short note. Roles for this faith are member, guide, host, student, guest. A record in Hours can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts hours rows and circle.
3. Open **Hours**. Edit a seeded row or create one.
4. Fill Sheet, Date, Tradition, Method or city, Hours, Verified locally, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Kept local

Traditions are not merged into one liturgy. A row names its tradition and its own date.

Manyhours does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `hour_sheets` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Manyhours row without overwriting each other’s last note.
- Keep a weekly digest that lists open hours rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

