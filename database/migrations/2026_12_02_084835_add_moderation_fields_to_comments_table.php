<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->string('author_name')->nullable()->after('body');
            $table->string('author_email')->nullable()->after('author_name');
            $table->string('status')->default('pending')->after('author_email');
            $table->index(['commentable_type', 'commentable_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropIndex(['commentable_type', 'commentable_id', 'status']);
            $table->dropColumn(['author_name', 'author_email', 'status']);
        });
    }
};
