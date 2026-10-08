# local_userstatedata

A Moodle **local plugin** that creates six database tables via `db/install.xml`.

## Tables created

Moodle requires all custom tables to be prefixed with the plugin's frankenstyle
name (`local_userstatedata_`) to avoid clashing with core or other plugins'
tables. So the requested tables map to:

| Requested name   | Actual table name                          | Fields |
|-------------------|---------------------------------------------|--------|
| type_of_user       | `local_userstatedata_type_of_user`          | id, type |
| designation        | `local_userstatedata_designation`           | id, name, typeofuserid (FK → type_of_user.id) |
| states              | `local_userstatedata_states`                | id, name, typeofuserid (FK → type_of_user.id) |
| district            | `local_userstatedata_district`              | id, name, statesid (FK → states.ncrb_statesid), ncrb_districtid |
| posting             | `local_userstatedata_posting`               | id, name, stateid (FK → states.id) |
| user_state_data     | `local_userstatedata_user_state_data`       | id, userid (FK → Moodle user.id), typeofuserid, designationid, statesid, districtid, postingid (all FKs, nullable), othervalue (nullable text) |

All tables also carry `timecreated`/`timemodified` audit columns (standard
Moodle practice) — remove them from `db/install.xml` if you don't want them.

## Installation

1. Copy the `local_userstatedata` folder into `<moodle_root>/local/`.
2. Visit **Site administration → Notifications** as an admin — Moodle will
   detect the new plugin and prompt you to install it, which runs
   `db/install.xml` and creates all six tables automatically.
3. (Optional) Visit **Site administration → Plugins → Local plugins →
   User State Data** to see the settings page, and
   `local/userstatedata/index.php` to see a live row-count check confirming
   the tables exist.

## What's included

- `version.php` – plugin version/requires metadata.
- `db/install.xml` – the six-table schema (XMLDB format).
- `db/access.php` – two capabilities: `local/userstatedata:view` and
  `local/userstatedata:manage`.
- `lang/en/local_userstatedata.php` – language strings.
- `lib.php` – helper functions (`local_userstatedata_add_type_of_user()`,
  `local_userstatedata_add_state()`, `local_userstatedata_save_user_state_data()`,
  etc.) so you don't have to hand-write `$DB` calls everywhere.
- `settings.php` – registers the plugin under **Local plugins** in admin settings.
- `index.php` – a minimal admin page showing row counts per table, useful to
  confirm the install worked.

## Extending

This plugin only ships the data layer + helper functions. To manage records
through the browser (add/edit/delete states, districts, postings, etc.) you'd
typically add:
- Moodle forms (`classes/form/*.php` using `moodleform`) for each table, and
- a small CRUD controller in `index.php` (or additional `manage_*.php` files).

That UI layer was left out since it wasn't part of the original request, but
the schema and helper functions above give you everything needed to build it.

## Upgrading later

If you need to add/change fields after this is installed on a live site,
don't edit `db/install.xml` directly (it only runs on *fresh* installs).
Instead:
1. Bump `$plugin->version` in `version.php`.
2. Add the corresponding `xmldb_local_userstatedata_upgrade($oldversion)`
   function in a new `db/upgrade.php`, using `$dbman->add_field()` /
   `$dbman->create_table()` etc.
