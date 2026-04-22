<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminModel extends Model
{
    protected $table = 'ADMIN';
    protected $primaryKey = 'ID_ADMIN';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['ID_ADMIN', 'USUARIO', 'CONTRASENA'];
}
