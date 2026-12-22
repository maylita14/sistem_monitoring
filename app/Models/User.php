<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    public $timestamps = false;
    protected $authPasswordName = 'kata_sandi';
    protected $rememberTokenName = '';
    protected $hidden = ['kata_sandi'];
}