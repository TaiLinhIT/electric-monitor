<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActiveType extends Model
{
    use HasFactory;
    protected $connection = 'sqlsrv';
    protected $table = 'ActiveType';
    protected $fillable = ['activeid','name'];
}
