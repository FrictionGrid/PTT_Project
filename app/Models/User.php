<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens,HasFactory, Notifiable;
    // ตารางมีอะไรบ้าง //
    protected $fillable = [
        'name',
        'email',
        'password',
    ]; 
    // ทำให้บางส่วนที่สำคัญไม่เเสดงตอน API //
    protected $hidden = [
        'password',
        'remember_token',
    ];
    // บอกว่าเก็บในตารางเเบบไหน // //  bcrypt //
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
