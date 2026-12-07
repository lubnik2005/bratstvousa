CREATE TABLE church_statistics (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    year INTEGER NOT NULL,
    city TEXT NOT NULL,
    state TEXT NOT NULL,
    leader TEXT NOT NULL,
    name TEXT,
    email TEXT,
    phone TEXT,
    numbers TEXT NOT NULL CHECK (json_valid(numbers)),
    candidates INTEGER NOT NULL,
    meeting_house INTEGER NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (name IS NOT NULL OR email IS NOT NULL OR phone IS NOT NULL)
);
