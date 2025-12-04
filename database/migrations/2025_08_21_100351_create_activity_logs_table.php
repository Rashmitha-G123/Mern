<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();

            // Who/what changed it
            $table->unsignedBigInteger('user_id')->nullable();    // set via session variable from app
            $table->string('source', 20)->default('db');          // 'db' (trigger) or 'app' (manual)
            $table->string('ip', 45)->nullable();                 // IPv4/IPv6
            $table->string('user_agent', 191)->nullable();

            // What changed
            $table->string('table_name', 100)->nullable();
            $table->string('action', 10);                         // insert | update | delete | login | logout | etc.
            $table->string('primary_key', 100)->nullable();       // store the PK value (as string)

            // Before/after snapshots (JSON supported in MySQL 5.7+/MariaDB 10.2+; otherwise LONGTEXT)
            $table->json('old_data')->nullable();
            $table->json('new_data')->nullable();

            $table->timestamps();

            $table->index(['table_name', 'action']);
            $table->index('user_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
