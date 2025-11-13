<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
class Userinformation extends Model
{
    protected $table = 'user_information';


    protected $fillable = [
        'first_name', 'last_name',
    ];
}
