<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Article categories, a call to action per article, download / newsletter sign-ups and the
 * settings edited in Admin → Integrations. Safe to run again if it stopped half way.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('post_categories')) {
            Schema::create('post_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('slug', 120)->unique();
                $table->string('meta_title')->nullable();
                $table->string('meta_description', 500)->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        $columns = [
            'post_category_id' => fn (Blueprint $t) => $t->unsignedBigInteger('post_category_id')->nullable()->index(),
            'cta_heading' => fn (Blueprint $t) => $t->string('cta_heading')->nullable(),
            'cta_text' => fn (Blueprint $t) => $t->string('cta_text', 500)->nullable(),
            'cta_label' => fn (Blueprint $t) => $t->string('cta_label', 80)->nullable(),
            'cta_url' => fn (Blueprint $t) => $t->string('cta_url', 500)->nullable(),
            'is_gated' => fn (Blueprint $t) => $t->boolean('is_gated')->default(false), // details asked before the PDF
            'hubspot_form' => fn (Blueprint $t) => $t->string('hubspot_form')->nullable(), // see App\Support\HubSpotForm
        ];
        foreach ($columns as $name => $add) {
            if (! Schema::hasColumn('posts', $name)) {
                Schema::table('posts', $add);
            }
        }

        if (! Schema::hasTable('leads')) {
            Schema::create('leads', function (Blueprint $table) {
                $table->id();
                $table->string('type', 20)->index(); // download | newsletter
                $table->string('email');
                $table->string('name')->nullable();
                $table->string('company')->nullable();
                $table->string('resource_title')->nullable(); // kept even if the guide is deleted later
                $table->string('resource_slug')->nullable();
                $table->boolean('gdpr_consent')->default(false);
                $table->boolean('marketing_consent')->default(false);
                $table->string('consent_text', 500)->nullable(); // the marketing wording the visitor accepted
                foreach (['source', 'medium', 'campaign', 'content', 'term'] as $utm) {
                    $table->string("utm_$utm", 100)->nullable();
                }
                $table->string('page_source')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->string('key', 60)->primary();
                $table->text('value')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('leads');
        Schema::table('posts', fn (Blueprint $t) => $t->dropIndex(['post_category_id']));
        Schema::dropColumns('posts', ['post_category_id', 'cta_heading', 'cta_text', 'cta_label', 'cta_url', 'is_gated', 'hubspot_form']);
        Schema::dropIfExists('post_categories');
    }
};
