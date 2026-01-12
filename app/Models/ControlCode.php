<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ControlCode extends Model
{
    use HasFactory;
    protected $connection = 'sqlsrv';
    protected $table = 'controlcode';
    protected $fillable = ['codeid','devid','code','activeid', 'codetypeid', 'name', 'factor', 'typeid', 'high','low','ifshow','ifcal'];
}
