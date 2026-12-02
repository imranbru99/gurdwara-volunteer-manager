# Guruseva

Guruseva assigns a sevadar to langar, shoes, or the divan, with the shift and the gurdwara.

![List in Guruseva](docs/screenshots/list.svg)

![Form in Guruseva](docs/screenshots/form.svg)

![Pocket view of Guruseva](docs/screenshots/pocket.svg)

Guruseva is a Sikhism desk for **Gurdwara Volunteer Manager**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Seva** and **Families**.

## December 2026

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Guruseva, that week is not a banner. You open **Seva** and write **Sevadar** while the date is still true. Guruseva assigns a sevadar to langar, shoes, or the divan, with the shift and the gurdwara.

## How it looks

The three pictures are this product. The list shows saved seva rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Sevadar | `volunteer` | string | written by the steward |
| Shift | `shift_on` | date | written by the steward |
| Duty | `duty` | select | langar, shoes, divan, cleaning, nagar_kirtan |
| Gurdwara | `gurdwara_name` | string | written by the steward |
| Confirmed | `confirmed` | bool | written by the steward |
| Hours | `hours` | int | written by the steward |
| Note | `note` | text | written by the steward |

**Sevadar.** On the Seva form this is the string a steward fills for Guruseva. A saved example from the seeder looks like: Sevadar 1.

**Shift.** On the Seva form this is the date a steward fills for Guruseva. A saved example from the seeder looks like: 2026-12-02.

**Duty.** On the Seva form this is the select a steward fills for Guruseva. A saved example from the seeder looks like: langar.

**Gurdwara.** On the Seva form this is the string a steward fills for Guruseva. A saved example from the seeder looks like: Gurdwara 1.

**Confirmed.** On the Seva form this is the bool a steward fills for Guruseva. A saved example from the seeder looks like: yes.

**Hours.** On the Seva form this is the int a steward fills for Guruseva. A saved example from the seeder looks like: 3.

**Note.** On the Seva form this is the text a steward fills for Guruseva. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Sevadar | Shift | Duty | Gurdwara | Confirmed | Hours | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Sevadar 1 | 2026-12-02 | langar | Gurdwara 1 | yes | 3 | Notes for note on record 1. |
| Sevadar 2 | 2026-12-03 | shoes | Gurdwara 2 | no | 7 | Notes for note on record 2. |
| Sevadar 3 | 2026-12-04 | divan | Gurdwara 3 | yes | 11 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## Families

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Seva can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts seva rows and families.
3. Open **Seva**. Edit a seeded row or create one.
4. Fill Sevadar, Shift, Duty, Gurdwara, Confirmed, Hours, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Boundaries

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Guruseva does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `guru_shifts` when a household asks for its own copy.
- Remind stewards the day before a dated **Shift** falls due.
- Let two people edit the same Guruseva row without overwriting each other’s last note.
- Keep a weekly digest that lists open seva rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

