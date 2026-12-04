<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'id_hak',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function hakAkses()
    {
        return $this->belongsTo(HakAkses::class, 'id_hak', 'id_hak');
    }

    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'id_user', 'id_user');
    }

    /**
     * Filter users by search keyword (username or email) and role name.
     */
    public function scopeFilter(Builder $query, ?string $search = null, ?string $role = null): Builder
    {
        $cleanSearch = trim((string) $search);
        if ($cleanSearch !== '') {
            $query->where(function (Builder $sub) use ($cleanSearch): void {
                $sub->where('username', 'like', "%{$cleanSearch}%")
                    ->orWhere('email', 'like', "%{$cleanSearch}%");
            });
        }

        $cleanRole = strtolower(trim((string) $role));
        if ($cleanRole !== '') {
            $query->whereHas('hakAkses', function (Builder $sub) use ($cleanRole): void {
                $sub->whereRaw('LOWER(nama_hak) = ?', [$cleanRole]);
            });
        }

        return $query;
    }
}