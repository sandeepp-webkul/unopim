<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Live rows keep deleted_token at 0, a deleted row stores its own id, so the email stays
     * unique among live admins while a deleted admin's address can be taken again.
     */
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table): void {
            $table->softDeletes();
            $table->unsignedInteger('deleted_token')->default(0);
        });

        Schema::table('admins', function (Blueprint $table): void {
            $table->dropUnique(['email']);
            $table->unique(['email', 'deleted_token'], 'admins_email_deleted_token_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table): void {
            $table->dropUnique('admins_email_deleted_token_unique');
        });

        Schema::table('admins', function (Blueprint $table): void {
            $table->unique('email');
            $table->dropColumn(['deleted_at', 'deleted_token']);
        });
    }
};
