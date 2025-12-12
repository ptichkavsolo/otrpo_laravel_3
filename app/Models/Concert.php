<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Concert extends Model
{
    use HasFactory, SoftDeletes;

    // Разрешённые поля для массового заполнения
    protected $fillable = [
        'title',
        'type',
        'description',
        'modal_description',
        'image',
        'date'
    ];

    // Мутаторы для даты (чтобы возвращалась в удобном формате)
    protected $dates = ['date'];

    public function getDateAttribute($value)
    {
        return Carbon::parse($value)
        ->locale('ru')              // русская локаль
        ->isoFormat('D MMMM YYYY'); // формат: 13 декабря 2025
    }

    // Пример аксессора для отображения даты
    public function getFormattedDateAttribute()
    {
        return $this->date->format('d.m.Y');
    }
}
