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
        Schema::create('isp_package_settings', function (Blueprint $table) {
            $table->id();
            $table->string('disclaimer_label')->default('Contoh paket kerja sama ASA dan THC');
            $table->string('tax_notice')->default('Harga belum termasuk PPN 11%, dapat disesuaikan sewaktu-waktu.');
            $table->string('effective_date_label')->default('');
            $table->string('service_area_text')->default('Kecamatan Banjarsari, Kabupaten Lebak, Banten');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('isp_package_settings');
    }
};
