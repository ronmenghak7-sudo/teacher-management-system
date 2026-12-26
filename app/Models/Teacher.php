<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $table = 'tbl_teacher';
    public $timestamps = false;
    protected $primaryKey = 'id';

    protected $fillable = [
        'full_name',
        'gender',
        'tel'
    ];


}
