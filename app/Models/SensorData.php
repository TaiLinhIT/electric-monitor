<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorData extends Model
{
    use HasFactory;
    protected $connection = 'sqlsrv';
    protected $table = 'SensorData';
    protected $fillable = ['logid', 'devid','codeid','value','day'];
    public function __construct()
    {
    }

}
