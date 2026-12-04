# iRonda API – SRS Patrol System Backend

The REST API and MySQL database behind **iRonda**, a digital patrol system for Malaysia's volunteer neighbourhood patrols (Skim Rondaan Sukarela). The Flutter app is in [srs-patrol-app](https://github.com/FeeqHai/srs-patrol-app).

Plain PHP 8 with no framework, running on XAMPP (Apache and MariaDB). Final year project, UTeM, 2026.

## Endpoints

24 endpoints in 6 modules. Every endpoint returns the same JSON shape:

```json
{ "status": "success" | "error", "message": "…", "data": { … } }
```

| Module | Endpoints |
| --- | --- |
| `auth/` | `login`, `register`, `get_profile`, `get_patrollers` |
| `attendance/` | `clock_in`, `clock_out`, `check_active_shift`, `log_equipment` |
| `incidents/` | `upload_incident`, `get_incidents`, `fetch_incidents`, `update_status`, `delete_incident`, `check_sos`, `get_lampiran_6_summary` |
| `equipment/` | `get_inventory`, `get_logs`, `manage_equipment` |
| `admin/` | `get_stats`, `get_active_shifts`, `squads`, `schedules`, `update_user` |
| `tracking/` | `sos_alert` |

The full reference, with parameters and responses, is in the app repo's [docs/CONTEXT.md](https://github.com/FeeqHai/srs-patrol-app/blob/main/docs/CONTEXT.md).

## Security

- **Login:** passwords are checked with `password_verify()` against bcrypt hashes, and the account must be `active`.
- **Tokens:** a JWT (HS256, 7-day expiry) holding `user_id`, `role` and `zone`, implemented in `config/jwt_utils.php`.
- **Access:** every endpoint except `login` and `register` requires `Authorization: Bearer <token>`. Admin-only endpoints also check that the role is `ketua_krt`.
- **Queries:** queries that take user input use mysqli prepared statements.
- **Secrets:** the JWT key and database settings live in `config/secrets.php`, which is git-ignored, or in environment variables. The API refuses to start if the JWT key is shorter than 32 characters.

### Anti-cheat attendance (`attendance/clock_in.php`)

The leader's QR code holds `SRS_ATTENDANCE|lat|lng|timestamp`. A clock-in is accepted only if:

1. the payload has the right format,
2. the QR code is no more than 65 seconds old, and
3. the patroller is within 100 m of the leader. The distance is worked out with the Haversine formula.

Only then is the attendance row saved and linked to the squad's schedule for that day.

## Setup (local, XAMPP)

1. Clone into XAMPP's `htdocs` folder as `srs_api`, so the app can reach it at `http://<host>/srs_api/`:
   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/FeeqHai/srs-api-backend.git srs_api
   ```
2. Create the secrets file:
   ```bash
   cp config/secrets.example.php config/secrets.php
   php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"   # paste the output as jwt_secret
   ```
   You can also set the `JWT_SECRET` environment variable instead.
3. Create a MySQL database named `srs_db` (utf8mb4). Build the 8 tables using the schema in [docs/CONTEXT.md §4](https://github.com/FeeqHai/srs-patrol-app/blob/main/docs/CONTEXT.md).
4. Optional: load test accounts with `php seed_users.php`. These are for local testing only. Never run it on a server anyone else can reach.
5. Start Apache and MySQL in XAMPP, then point the app's `baseUrl` at this API.

## Database

8 InnoDB tables with UUID primary keys: `users`, `squads`, `squad_members`, `schedules`, `attendance`, `equipment_inventory`, `equipment_logs` and `incidents`. Incident photos are saved under `uploads/incidents/`.

## Author

**Mohamad Rafeeq Haiqal** · [GitHub @FeeqHai](https://github.com/FeeqHai)
