<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorType extends Model
{
    use HasFactory;
    protected $connection = 'sqlsrv';
    protected $table = 'SensorType';
    protected $fillable =['typeid','name'];

}
