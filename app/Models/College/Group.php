<?php

namespace App\Models\College;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    //разрешаю заполнять эти поля
    protected $fillable = [
        'name', // или 'title', если так называется колонка
        'course',
        'specialty',
    ];
}
