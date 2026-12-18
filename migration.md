# Migration dans database.sqlite
```bash
sqlite3 -bail database.sqlite <<'SQL'
PRAGMA foreign_keys = OFF;
.read schema.sql
.read seed.sql
PRAGMA foreign_keys = ON;
PRAGMA foreign_key_check;
``