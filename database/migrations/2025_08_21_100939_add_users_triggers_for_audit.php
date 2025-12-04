<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // INSERT
        DB::unprepared(<<<'SQL'
        DROP TRIGGER IF EXISTS users_after_insert;
        CREATE TRIGGER users_after_insert
        AFTER INSERT ON users
        FOR EACH ROW
        BEGIN
            INSERT INTO activity_logs
            (user_id, source, ip, user_agent, table_name, action, primary_key, old_data, new_data, created_at, updated_at)
            VALUES
            (
                @audit_user_id,            -- NULL if outside Laravel
                COALESCE(@audit_source,'db'),
                @audit_ip,
                @audit_ua,
                'users',
                'insert',
                CAST(NEW.id AS CHAR),
                NULL,
                JSON_OBJECT(
                    'id', NEW.id,
                    'name', NEW.name,
                    'email', NEW.email
                    -- add more columns as needed
                ),
                NOW(), NOW()
            );
        END;
        SQL);

        // UPDATE
        DB::unprepared(<<<'SQL'
        DROP TRIGGER IF EXISTS users_after_update;
        CREATE TRIGGER users_after_update
        AFTER UPDATE ON users
        FOR EACH ROW
        BEGIN
            INSERT INTO activity_logs
            (user_id, source, ip, user_agent, table_name, action, primary_key, old_data, new_data, created_at, updated_at)
            VALUES
            (
                @audit_user_id,
                COALESCE(@audit_source,'db'),
                @audit_ip,
                @audit_ua,
                'users',
                'update',
                CAST(NEW.id AS CHAR),
                JSON_OBJECT(
                    'id', OLD.id,
                    'name', OLD.name,
                    'email', OLD.email
                ),
                JSON_OBJECT(
                    'id', NEW.id,
                    'name', NEW.name,
                    'email', NEW.email
                ),
                NOW(), NOW()
            );
        END;
        SQL);

        // DELETE
        DB::unprepared(<<<'SQL'
        DROP TRIGGER IF EXISTS users_after_delete;
        CREATE TRIGGER users_after_delete
        AFTER DELETE ON users
        FOR EACH ROW
        BEGIN
            INSERT INTO activity_logs
            (user_id, source, ip, user_agent, table_name, action, primary_key, old_data, new_data, created_at, updated_at)
            VALUES
            (
                @audit_user_id,
                COALESCE(@audit_source,'db'),
                @audit_ip,
                @audit_ua,
                'users',
                'delete',
                CAST(OLD.id AS CHAR),
                JSON_OBJECT(
                    'id', OLD.id,
                    'name', OLD.name,
                    'email', OLD.email
                ),
                NULL,
                NOW(), NOW()
            );
        END;
        SQL);
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS users_after_insert;');
        DB::unprepared('DROP TRIGGER IF EXISTS users_after_update;');
        DB::unprepared('DROP TRIGGER IF EXISTS users_after_delete;');
    }
};
