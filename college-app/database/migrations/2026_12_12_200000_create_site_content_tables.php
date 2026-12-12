<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Module M2: the website's content moves from config/*.php into the database.
 *
 * - site_settings holds single values and nested structures (department name,
 *   vision, contact details, SPYDER/HiLARICAS details ...), one row per key.
 * - Every content LIST gets its own table so the admin panel can add, edit,
 *   reorder and delete entries.
 *
 * Nested lists (rules, details, qualifications ...) are stored as JSON text in
 * longText columns, NOT MySQL's JSON type: that type re-orders object keys, and
 * the website must render exactly as before. Dates are kept as 'YYYY-MM-DD'
 * text so they come back exactly as written.
 *
 * Creates new tables only; nothing existing is changed.
 */
return new class extends Migration
{
    /** Tables created here, in creation order (dropped in reverse by down()). */
    private const TABLES = [
        'site_settings', 'programmes', 'faculty_members', 'research_profiles', 'department_events',
        'featured_events', 'recruiters', 'announcements', 'newsletters', 'downloads', 'learning_resources',
        'achievements', 'gallery_photos', 'management_members', 'ranking_items', 'fest_events',
    ];

    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 50);              // content group = former config file, e.g. 'department'
            $table->string('key', 100);               // e.g. 'vision', 'contact', 'hod'
            $table->longText('value')->nullable();    // JSON-encoded value
            $table->timestamps();
            $table->unique(['group', 'key']);
        });

        // Courses: the B.Sc. IT (ug) and M.Sc. IT (pg) programmes
        Schema::create('programmes', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->unique();     // 'ug' | 'pg'
            $table->string('name', 150);
            $table->string('short_name', 50)->nullable();
            $table->string('level', 100)->nullable();
            $table->string('duration', 50)->nullable();
            $table->string('duration_phrase', 50)->nullable();
            $table->unsignedTinyInteger('semesters')->nullable();
            $table->string('intake', 100)->nullable();
            $table->text('eligibility')->nullable();
            $table->string('affiliation', 100)->nullable();
            $table->string('syllabus_url', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('faculty_members', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('designation', 150);
            $table->string('qualification')->nullable();
            $table->string('specialisation')->nullable();
            $table->string('photo')->nullable();      // path inside public/
            $table->string('profile', 500)->nullable(); // public research profile URL (Vidwan)
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('research_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('vidwan_id', 20)->unique();
            $table->string('name', 150);
            $table->string('designation', 150)->nullable();
            $table->string('department', 150)->nullable();
            $table->string('institution', 150)->nullable();
            $table->longText('qualifications')->nullable(); // JSON list of {degree, year, institution}
            $table->longText('expertise')->nullable();      // JSON list of strings
            $table->string('experience', 100)->nullable();
            $table->unsignedInteger('publications')->nullable();
            $table->string('orcid', 50)->nullable();
            $table->string('scholar', 500)->nullable();
            $table->string('researcherid', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('department_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('date', 10);
            $table->string('type', 150)->nullable();
            $table->text('summary')->nullable();
            $table->string('link', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('featured_events', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('name');
            $table->string('tagline')->nullable();
            $table->string('type', 150)->nullable();
            $table->string('date', 10)->nullable();
            $table->string('venue')->nullable();
            $table->string('guests')->nullable();
            $table->text('summary')->nullable();
            $table->longText('details')->nullable();     // JSON list of paragraphs
            $table->longText('highlights')->nullable();  // JSON list of strings
            $table->string('image')->nullable();
            $table->string('image_alt', 500)->nullable();
            $table->string('source_url', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('recruiters', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('logo')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Notices & announcements
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('date', 10);
            $table->string('tag', 100)->nullable();
            $table->string('title');
            $table->text('text')->nullable();
            $table->string('link', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('newsletters', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('date', 10)->nullable();
            $table->string('url', 500);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('meta')->nullable();
            $table->string('icon', 40)->nullable();
            $table->string('url', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('learning_resources', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('text')->nullable();
            $table->string('url', 500);
            $table->string('icon', 40)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('date', 10);
            $table->string('category', 40);
            $table->string('title');
            $table->string('result')->nullable();
            $table->text('people')->nullable();
            $table->text('event')->nullable();
            $table->text('text')->nullable();
            $table->string('image_sm')->nullable();
            $table->string('image_lg')->nullable();
            $table->unsignedSmallInteger('image_w')->nullable();
            $table->unsignedSmallInteger('image_h')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Gallery: 'photos' (department photos), 'hilaricas' and 'spyder' albums
        Schema::create('gallery_photos', function (Blueprint $table) {
            $table->id();
            $table->string('collection', 20)->index();
            $table->string('category', 40)->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('caption');
            $table->string('image_sm');
            $table->string('image_lg');
            $table->unsignedSmallInteger('image_w');
            $table->unsignedSmallInteger('image_h');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('management_members', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('role', 150)->nullable();
            $table->text('text')->nullable();
            $table->string('photo')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Home page "Rankings & Recognition" logos
        Schema::create('ranking_items', function (Blueprint $table) {
            $table->id();
            $table->string('label', 100);
            $table->string('text', 150)->nullable();
            $table->string('logo');
            $table->string('alt')->nullable();
            $table->unsignedSmallInteger('w');
            $table->unsignedSmallInteger('h');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // SPYDER and HiLARICAS competition lists (one table, 'festival' says which)
        Schema::create('fest_events', function (Blueprint $table) {
            $table->id();
            $table->string('festival', 20)->index();  // 'spyder' | 'hilaricas'
            $table->string('code', 10)->nullable();
            $table->string('slug', 100);
            $table->string('name', 150);
            $table->string('subtitle', 150)->nullable();
            $table->string('english', 150)->nullable();
            $table->string('lang', 10)->nullable();
            $table->string('kind', 100)->nullable();
            $table->string('icon', 40)->nullable();
            $table->string('category', 40)->nullable();
            $table->string('stage', 40)->nullable();
            $table->string('time', 100)->nullable();
            $table->string('team', 100)->nullable();
            $table->string('duration', 100)->nullable();
            $table->string('topic')->nullable();
            $table->text('summary')->nullable();
            $table->longText('rules')->nullable();    // JSON list of rule lines (kept exactly)
            $table->string('fit', 50)->nullable();
            $table->longText('prizes')->nullable();   // JSON list
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['festival', 'slug']);
        });
    }

    public function down(): void
    {
        foreach (array_reverse(self::TABLES) as $table) {
            Schema::dropIfExists($table);
        }
    }
};
