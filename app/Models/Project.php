<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    //
    use Hasfactory;

    protected $table ='projects';


    protected $fillable = [
        'title',
        'description',
        'teknologi',
        'image',
        'status',
    ];
}
