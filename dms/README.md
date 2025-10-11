# Document Management System (PHP + MySQL)

A clean, minimal DMS with authentication, RBAC, document uploads with versioning, secure downloads, and audit logging.

## Setup

1. Copy `.env.example` to `.env` and configure DB credentials.
2. Create database `dms` (or update `DB_NAME`).
3. Run the setup script:

```bash
php scripts/setup.php
```

4. Start a PHP dev server:

```bash
php -S 0.0.0.0:8000 -t public
```

Login with the admin from `.env`.

## Features
- Auth with password hashing
- Role-based access (admin/user)
- Upload documents (versioned per title)
- List, search, and download documents
- Audit log for uploads/downloads/logins
- Admin: manage users

## Notes
- Files stored under `storage/uploads`
- Bootstrap 5 UI
