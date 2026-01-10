<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Grammars\PostgresGrammar;
use Illuminate\Support\Fluent;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("CREATE TYPE member_role AS ENUM('Admin', 'Manager', 'Salesman', 'Clerk', 'Buyers')");
        DB::statement("CREATE TYPE active_row AS ENUM('Yes', 'No')");

        PostgresGrammar::macro('typeMember_role', function (Fluent $column) {
            return 'member_role';
        });

        PostgresGrammar::macro('typeActive_row', function (Fluent $column) {
            return 'active_row';
        });

        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw("gen_random_uuid()"));
            $table->text('name');
            $table->text('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->text('password');
            $table->text("salt");
            $table->addColumn('member_role', 'role')->default('Clerk');
            $table->addColumn('active_row', 'active')->default('Yes');
            $table->rememberToken();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('user_profile', function (Blueprint $table) {
            $table->foreignUuid('user_id')
                ->primary()
                ->constrained(table: 'users', column: 'id')
                ->cascadeOnDelete();
            $table->text('avatar_url')->nullable();
            $table->text('bio')->nullable();
            $table->text('phone')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('brands', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw("gen_random_uuid()"));
            $table->text('name')->unique();
            $table->text('slug')->unique();
            $table->text('logo')->nullable();
            $table->addColumn('active_row', 'active')->default('Yes');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw("gen_random_uuid()"));
            $table->text('name');
            $table->text('slug')->unique();
            $table->uuid('parent_id')->nullable();
            $table->addColumn('active_row', 'active')->default('Yes');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->foreign('parent_id')
                ->references('id')
                ->on('categories')
                ->onDelete('set null');
        });

        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw("gen_random_uuid()"));
            $table->text('name');
            $table->text('slug')->unique();

            $table->foreignUuid('brand_id')
                ->constrained(table: 'brands', column: 'id')
                ->restrictOnDelete();

            $table->foreignUuid('category_id')
                ->constrained(table: 'categories', column: 'id')
                ->restrictOnDelete();

            $table->text('description')->nullable();

            $table->decimal('price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();

            $table->text('thumbnail')->nullable();

            $table->addColumn('active_row', 'active')->default('Yes');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw("gen_random_uuid()"));
            $table->foreignUuid('product_id')->constrained(table: 'products', column: 'id')->restrictOnDelete();
            $table->text('image_url');
            $table->integer('position')->default(1);
            $table->addColumn('active_row', 'active')->default('Yes');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw("gen_random_uuid()"));
            $table->foreignUuid('product_id')->constrained(table: 'products', column: 'id')->restrictOnDelete();

            $table->text('variant_name');
            $table->text('variant_value');

            $table->decimal('extra_price', 10, 2)->nullable();
            $table->text('sku')->unique();

            $table->addColumn('active_row', 'active')->default('Yes');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('inventories', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw("gen_random_uuid()"));
            $table->foreignUuid('product_id')->constrained(table: 'products', column: 'id')->cascadeOnDelete();
            $table->integer('stock')->default(0);
            $table->text('warehouse_location')->nullable();
            $table->addColumn('active_row', 'active')->default('Yes');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('product_attributes', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw("gen_random_uuid()"));
            $table->foreignUuid('product_id')->constrained(table: 'products', column: 'id')->cascadeOnDelete();
            $table->string('attribute_name');
            $table->string('attribute_value');
            $table->addColumn('active_row', 'active')->default('Yes');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('brands');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('inventories');
        Schema::dropIfExists('product_attributes');
    }
};
