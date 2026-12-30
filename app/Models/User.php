<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/** Akun petugas desa: admin dan operator. Warga tidak punya akun. */
class User extends Authenticatable
{
    public const ADMIN = 'admin';
    public const OPERATOR = 'operator';

    protected $primaryKey = 'id_user';
    protected $rememberTokenName = '';

    protected $fillable = ['nama', 'username', 'email', 'password', 'role', 'aktif'];
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // SR-06: otomatis di-hash bcrypt saat disimpan
            'aktif' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ADMIN;
    }

    public function isOperator(): bool
    {
        return $this->role === self::OPERATOR;
    }
}
