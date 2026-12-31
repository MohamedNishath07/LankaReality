<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->unsignedBigInteger('property_id')->nullable()->change();
            $table->string('customer_phone')->nullable()->change();
            $table->string('subject')->nullable();
        });
    }

    public function down(): void
    {
        if (DB::table('inquiries')->whereNull('property_id')->orWhereNull('customer_phone')->orWhereNotNull('subject')->exists()) {
            throw new RuntimeException('Archive general messages before reverting this migration.');
        }
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn('subject');
            $table->unsignedBigInteger('property_id')->nullable(false)->change();
            $table->string('customer_phone')->nullable(false)->change();
        });
    }
};
