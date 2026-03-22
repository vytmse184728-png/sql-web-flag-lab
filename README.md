## SQL Lab

Add the required environment variable to the `db` service in `docker-compose.yml`:

```yaml
environment:
  CYBER_RANGE_FLAG: ${CYBER_RANGE_FLAG:?CYBER_RANGE_FLAG env is required}
```

Create a new init file:

```text
data/flag_init.sh
```

This script will:

* read the `CYBER_RANGE_FLAG` environment variable
* create the `cyber_range_flags` table if it does not already exist
* insert the flag into that table

### Result

* When the database is initialized, the flag will be stored in the `cyber_range_flags` table.
* The current UI does not query this table, so the flag will not be exposed through the normal web interface.

