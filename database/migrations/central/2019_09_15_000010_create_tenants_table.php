<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTenantsTable extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id', '13')->unique();
            $table->string('tenant_name')->unique();
            $table->string('tenant_email')->unique();
            $table->string('tenant_phone')->nullable();
            $table->string('tenant_address')->nullable();
            $table->string('tenant_database')->unique();
            $table->boolean('is_active')->default(true);
            $table->json('data')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
}
