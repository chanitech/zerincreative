<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The redesign has one portfolio page without categories or per-project
 * galleries, and richer service and enquiry details. Portfolio and service
 * rows are seeded content; stored enquiries are left untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->text('intro')->nullable()->after('tagline');
        });
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('accent');
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropConstrainedForeignId('work_category_id');
        });
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['client', 'body', 'gallery', 'year', 'is_featured']);
        });
        Schema::drop('work_categories');

        Schema::table('inquiries', function (Blueprint $table) {
            $table->string('budget', 60)->nullable()->after('topic');
            $table->timestamp('consented_at')->nullable()->after('message');
        });
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn(['budget', 'consented_at']);
        });

        Schema::create('work_categories', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('short_title');
            $table->string('slug')->unique();
            $table->text('intro');
            $table->string('theme', 16)->default('light');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Nullable: existing projects have no category to go back to until the old seeders run.
        Schema::table('projects', function (Blueprint $table) {
            $table->foreignId('work_category_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('client')->nullable();
            $table->text('body')->nullable();
            $table->json('gallery')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->boolean('is_featured')->default(false);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->string('accent', 16)->default('blue');
        });
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('intro');
        });
    }
};
