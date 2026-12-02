<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cms', function (Blueprint $table) {
            $table->foreignId('admin_id')
                ->nullable()
                ->after('user_id')
                ->constrained('admins')
                ->cascadeOnDelete();

            $table->unique(['admin_id', 'code']);
        });

        Schema::table('cms', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('cms', function (Blueprint $table) {
            $table->dropUnique(['admin_id', 'code']);
            $table->dropForeign(['admin_id']);
            $table->dropColumn('admin_id');

            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};