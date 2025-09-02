<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Crud extends Model
{
    protected $table = "cruds";
    protected $fillable = [
          'text_field',
          'radio_field',
          'checkbox',
         'select_field',
          'date_field',
         'file_field',
           'textarea_field'
    ];

    protected $casts = [
        'checkbox'=> 'array',
    ];
}
