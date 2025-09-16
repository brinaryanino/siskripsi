<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'nim_nidn',
        'role',
        'program_studi_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    /**
     * A user (student/lecturer) belongs to one ProgramStudi.
     */
    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }
    /**
     * A user (as a student) can have many thesis proposals.
     */
    public function pengajuanJudulMahasiswa(): HasMany
    {
        return $this->hasMany(PengajuanJudul::class, 'mahasiswa_id');
    }

    /**
     * A user (as a lecturer) can be the first supervisor for many proposals.
     */
    public function bimbinganSatu(): HasMany
    {
        return $this->hasMany(PengajuanJudul::class, 'dosen_pembimbing_1_id');
    }

    /**
     * A user (as a lecturer) can be the second supervisor for many proposals.
     */
    public function bimbinganDua(): HasMany
    {
        return $this->hasMany(PengajuanJudul::class, 'dosen_pembimbing_2_id');
    }
}
