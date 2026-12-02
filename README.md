# Circleword

Circleword names the home circle, the chapter on the table this week, and the person bringing next Wednesday's passage.

![List in Circleword](docs/screenshots/list.svg)

![Form in Circleword](docs/screenshots/form.svg)

![Pocket view of Circleword](docs/screenshots/pocket.svg)

Circleword is a Christianity desk for **Bible Study Group**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Circles** and **Households**.

## December 2026

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Circleword, that week is not a banner. You open **Circles** and write **Circle** while the date is still true. Circleword names the home circle, the chapter on the table this week, and the person bringing next Wednesday's passage.

## How it looks

The three pictures are this product. The list shows saved circles rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Circle | `circle_name` | string | written by the steward |
| Chapter | `chapter_ref` | string | written by the steward |
| Meets | `meets_on` | date | written by the steward |
| Host | `host_name` | string | written by the steward |
| Brings next passage | `next_bringer` | string | written by the steward |
| Level | `level` | select | new, steady, teachers |
| Opening question | `question` | text | written by the steward |

**Circle.** On the Circles form this is the string a steward fills for Circleword. A saved example from the seeder looks like: Circle 1.

**Chapter.** On the Circles form this is the string a steward fills for Circleword. A saved example from the seeder looks like: Chapter 1.

**Meets.** On the Circles form this is the date a steward fills for Circleword. A saved example from the seeder looks like: 2026-12-02.

**Host.** On the Circles form this is the string a steward fills for Circleword. A saved example from the seeder looks like: Host 1.

**Brings next passage.** On the Circles form this is the string a steward fills for Circleword. A saved example from the seeder looks like: Brings next passage 1.

**Level.** On the Circles form this is the select a steward fills for Circleword. A saved example from the seeder looks like: new.

**Opening question.** On the Circles form this is the text a steward fills for Circleword. A saved example from the seeder looks like: Notes for opening question on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Circle | Chapter | Meets | Host | Brings next passage | Level | Opening question |
| --- | --- | --- | --- | --- | --- | --- |
| Circle 1 | Chapter 1 | 2026-12-02 | Host 1 | Brings next passage 1 | new | Notes for opening question on record 1. |
| Circle 2 | Chapter 2 | 2026-12-03 | Host 2 | Brings next passage 2 | steady | Notes for opening question on record 2. |
| Circle 3 | Chapter 3 | 2026-12-04 | Host 3 | Brings next passage 3 | teachers | Notes for opening question on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## Households

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Circles can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts circles rows and households.
3. Open **Circles**. Edit a seeded row or create one.
4. Fill Circle, Chapter, Meets, Host, Brings next passage, Level, Opening question.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Boundaries

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Circleword does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `study_circles` when a household asks for its own copy.
- Remind stewards the day before a dated **Chapter** falls due.
- Let two people edit the same Circleword row without overwriting each other’s last note.
- Keep a weekly digest that lists open circles rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

