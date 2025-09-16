<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramStudi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_prodi',
        'kode_prodi',
    ];

    /**
     * A ProgramStudi has many Users (students/lecturers).
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'program_studi_id');
    }
}
