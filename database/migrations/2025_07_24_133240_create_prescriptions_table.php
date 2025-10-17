<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrescriptionsTable extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();

            // patient_id optionnel, relation vers users
            $table->foreignId('patient_id')->nullable()->constrained('users')->onDelete('cascade');

            // nom patient saisi manuellement (obligatoire)
            $table->string('patient_name');

            $table->date('date_prescription')->nullable();

            // prescripteur (tech/biologiste)
            $table->foreignId('prescripteur_id')->nullable()->constrained('users')->onDelete('set null');

            $table->boolean('valide')->default(false);
            $table->boolean('archivee')->default(false);
            $table->boolean('paye')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
}
