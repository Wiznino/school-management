<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    protected $fillable = [
        'campus_id',
        'student_number',
        'first_name',
        'last_name',
        'preferred_name',
        'gender',
        'date_of_birth',
        'education_level',
        'grade_or_program',
        'admission_date',
        'status',
        'email',
        'phone',
        'guardian_name',
        'guardian_email',
        'guardian_phone',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'admission_date' => 'date',
        ];
    }

    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class);
    }
}
