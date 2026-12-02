# Gurmatlesson

Gurmatlesson plans a gurmat class, the bani or the history, the teacher, and the homework pauri.

![List in Gurmatlesson](docs/screenshots/list.svg)

![Form in Gurmatlesson](docs/screenshots/form.svg)

![Pocket view of Gurmatlesson](docs/screenshots/pocket.svg)

Gurmatlesson is a Sikhism desk for **Sikh Education**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Classes** and **Families**.

## The work this week

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Gurmatlesson, that week is not a banner. You open **Classes** and write **Class** while the date is still true. Gurmatlesson plans a gurmat class, the bani or the history, the teacher, and the homework pauri.

## Screens

The three pictures are this product. The list shows saved classes rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Class | `class_name` | string | written by the steward |
| Text | `text_name` | string | written by the steward |
| Teacher | `teacher_name` | string | written by the steward |
| Taught | `taught_on` | date | written by the steward |
| Homework pauri | `homework_pauri` | string | written by the steward |
| Ready | `ready` | bool | written by the steward |
| Plan | `plan` | text | written by the steward |

**Class.** On the Classes form this is the string a steward fills for Gurmatlesson. A saved example from the seeder looks like: Class 1.

**Text.** On the Classes form this is the string a steward fills for Gurmatlesson. A saved example from the seeder looks like: Text 1.

**Teacher.** On the Classes form this is the string a steward fills for Gurmatlesson. A saved example from the seeder looks like: Teacher 1.

**Taught.** On the Classes form this is the date a steward fills for Gurmatlesson. A saved example from the seeder looks like: 2026-12-02.

**Homework pauri.** On the Classes form this is the string a steward fills for Gurmatlesson. A saved example from the seeder looks like: Homework pauri 1.

**Ready.** On the Classes form this is the bool a steward fills for Gurmatlesson. A saved example from the seeder looks like: yes.

**Plan.** On the Classes form this is the text a steward fills for Gurmatlesson. A saved example from the seeder looks like: Notes for plan on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Class | Text | Teacher | Taught | Homework pauri | Ready | Plan |
| --- | --- | --- | --- | --- | --- | --- |
| Class 1 | Text 1 | Teacher 1 | 2026-12-02 | Homework pauri 1 | yes | Notes for plan on record 1. |
| Class 2 | Text 2 | Teacher 2 | 2026-12-03 | Homework pauri 2 | no | Notes for plan on record 2. |
| Class 3 | Text 3 | Teacher 3 | 2026-12-04 | Homework pauri 3 | yes | Notes for plan on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Classes can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts classes rows and families.
3. Open **Classes**. Edit a seeded row or create one.
4. Fill Class, Text, Teacher, Taught, Homework pauri, Ready, Plan.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Honest limits

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Gurmatlesson does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `gurmat_classes` when a household asks for its own copy.
- Remind stewards the day before a dated **Text** falls due.
- Let two people edit the same Gurmatlesson row without overwriting each other’s last note.
- Keep a weekly digest that lists open classes rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

