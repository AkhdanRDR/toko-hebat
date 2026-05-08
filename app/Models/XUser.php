<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class XUser extends Authenticatable
{
    use HasApiTokens, Notifiable, HasUuids, SoftDeletes, HasRoles;
    protected $table = 'xusers';
    protected $fillable = ['name', 'email', 'password'];
    protected $guard_name = 'web';
}
