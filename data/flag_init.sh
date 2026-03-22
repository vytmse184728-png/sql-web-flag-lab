#!/bin/sh
set -eu

: "${CYBER_RANGE_FLAG:?CYBER_RANGE_FLAG env is required}"

FLAG_SQL=$(printf '%s' "$CYBER_RANGE_FLAG" | sed "s/'/''/g")

mariadb -uroot -p"${MARIADB_ROOT_PASSWORD}" "${MARIADB_DATABASE}" <<SQL
CREATE TABLE IF NOT EXISTS cyber_range_flags (
  id INT AUTO_INCREMENT PRIMARY KEY,
  flag_value TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DELETE FROM cyber_range_flags;
INSERT INTO cyber_range_flags (flag_value) VALUES ('${FLAG_SQL}');
SQL