<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanJudul extends Model
{
    use HasFactory;

    protected $fillable = [
        'mahasiswa_id',
        'judul_1',
        'judul_2',
        'judul_3',
        'deskripsi',
        'status',
        'judul_diterima',
        'catatan_revisi',
        'dosen_pembimbing_1_id',
        'dosen_pembimbing_2_id',
    ];

    /**
     * Each proposal belongs to one student.
     */
    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    /**
     * Each proposal can have one first supervisor.
     */
    public function pembimbingSatu(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_pembimbing_1_id');
    }

    /**
     * Each proposal can have one second supervisor.
     */
    public function pembimbingDua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_pembimbing_2_id');
    }
}
