<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = ['title', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    // many-to-many: тест ↔ сұрақтар (question_test)
    public function questions()
    {
        return $this->belongsToMany(Question::class)->withPivot('position')->orderBy('question_test.position');
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }
}
