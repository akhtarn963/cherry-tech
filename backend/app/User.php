<?php
namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles, HasApiTokens, Notifiable;
/**
 * The attributes that are mass assignable.
 *
 * @var array
 */
    protected $fillable = [
        'first_name', 'last_name', 'phone', 'country_code', 'email', 'user_name', 'password', 'user_type', 'ref_model_id', 'otp_password', 'status',
    ];
/**
 * The attributes that should be hidden for arrays.
 *
 * @var array
 */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function AauthAcessToken()
    {
        return $this->hasMany('\App\OauthAccessToken');
    }
}
