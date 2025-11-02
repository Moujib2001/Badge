<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            
            // Informations personnelles
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('email')->unique();
            $table->string('country');
            $table->string('city');
            
            // Informations professionnelles
            $table->string('visitor_type');
            $table->string('position');
            $table->string('company_name');
            $table->string('website')->nullable();
            $table->string('company_size')->nullable();
            $table->string('sector');
            
            // Intérêts et préférences
            $table->json('visit_reason'); // Raisons de visite (array)
            $table->json('products_services')->nullable(); // Produits d'intérêt (array)
            $table->string('how_heard');
            
            // QR Code et vérification
            $table->string('qr_code')->unique();
            $table->boolean('checked_in')->default(false);
            $table->timestamp('checked_in_at')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};