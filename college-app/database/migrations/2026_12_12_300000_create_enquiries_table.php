<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * M4: enquiries sent from the Contact page form, read in the admin inbox.
 * A new table only; no existing table changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150);
            $table->string('phone', 30)->nullable();
            $table->string('subject', 150);
            $table->text('message');
            $table->timestamp('read_at')->nullable();          // null = unread
            $table->char('fingerprint', 64)->index();          // same sender + subject + message = duplicate
            $table->string('ip_address', 45)->nullable();      // for spotting spam; shown to admins only
            $table->timestamps();

            $table->index(['read_at', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
