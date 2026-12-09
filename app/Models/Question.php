<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['text', 'scale', 'reverse', 'critical'];

    protected $casts = [
        'reverse' => 'boolean',
        'critical' => 'boolean',
    ];

    // Психологиялық тұрақтылық шкалалары
    public const SCALES = [
        'stress'  => 'Стресске төзімділік',
        'emotion' => 'Эмоционалдық тұрақтылық',
        'fatigue' => 'Шаршау және ұйқы',
        'focus'   => 'Зейін шоғырландыру',
        'team'    => 'Ұжымдық қолдау',
    ];

    // Лайкерт шкаласы
    public const OPTIONS = [
        1 => 'Мүлдем келіспеймін',
        2 => 'Келіспеймін',
        3 => 'Бейтарап',
        4 => 'Келісемін',
        5 => 'Толық келісемін',
    ];

    public function tests()
    {
        return $this->belongsToMany(Test::class)->withPivot('position');
    }
}
