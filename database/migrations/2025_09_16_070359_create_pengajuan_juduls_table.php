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
        Schema::create('pengajuan_juduls', function (Blueprint $table) {
            $table->id();

            // The student who submitted this proposal
            $table->foreignId('mahasiswa_id')->constrained('users')->onDelete('cascade');

            // Proposed Titles (up to 3 options)
            $table->text('judul_1');
            $table->text('judul_2')->nullable();
            $table->text('judul_3')->nullable();

            $table->text('deskripsi')->comment('General description or abstract for the proposals');

            // Status of the proposal
            $table->enum('status', ['pending', 'ditinjau', 'disetujui', 'ditolak'])->default('pending');

            // Information after review
            $table->tinyInteger('judul_diterima')->nullable()->comment('Which title was approved: 1, 2, or 3');
            $table->text('catatan_revisi')->nullable()->comment('Feedback or revision notes from the lecturer');

            // Assigned supervisors (after approval)
            $table->foreignId('dosen_pembimbing_1_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('dosen_pembimbing_2_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_juduls');
    }
};
