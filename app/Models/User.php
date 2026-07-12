<?php

namespace App\Models;
use Illuminate\Auth\Passwords\CanResetPassword as CanResetPasswordTrait;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
class User extends Authenticatable implements canResetPassword
{
    use HasApiTokens, HasFactory, Notifiable , CanResetPasswordTrait;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'mobile',
        'password',
        'national_code',
        'profile_img',
        'last_ip',
        'last_user_agent',
        'status'
    ];
    protected $guarded = [
        'email_verified_at',
        'mobile_verified_at',
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'mobile_verified_at' => 'datetime',
    ];
    public function cart(){
        return $this->hasOne(Cart::class);
    }
    public function logs(){
        return $this->hasMany(SiteLog::class,'user_id')->latest();
    }
    public function addresses(){
        return $this->hasMany(ShippingAddress::class,'user_id');
    }
    public function orders(){
        return $this->hasMany(Order::class,'user_id');
    }
}
