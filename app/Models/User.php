<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


        // Relation avec les rôles
        public function roles(): BelongsToMany
        {
            return $this->belongsToMany(Role::class);
        }

        // Vérifier si l'utilisateur a un rôle
        public function hasRole($role): bool
        {
            if (is_string($role)) {
                return $this->roles->contains('slug', $role);
            }
            return (bool) $role->intersect($this->roles)->count();
        }

        // Vérifier si l'utilisateur a l'un des rôles
        public function hasAnyRole($roles): bool
        {
            if (is_array($roles)) {
                foreach ($roles as $role) {
                    if ($this->hasRole($role)) {
                        return true;
                    }
                }
            } else {
                return $this->hasRole($roles);
            }
            return false;
        }

        // Assigner un rôle
        public function assignRole($role): void
        {
            if (is_string($role)) {
                $role = Role::where('slug', $role)->firstOrFail();
            }
            $this->roles()->syncWithoutDetaching($role);
        }

        // Retirer un rôle
        public function removeRole($role): void
        {
            if (is_string($role)) {
                $role = Role::where('slug', $role)->firstOrFail();
            }
            $this->roles()->detach($role);
        }

        // Vérifier si admin
        public function isAdmin(): bool
        {
            return $this->hasRole('admin');
        }

        // Vérifier si RH
        public function isRH(): bool
        {
            return $this->hasRole('rh');
        }

        // Vérifier si comptable
        public function isComptable(): bool
        {
            return $this->hasRole('comptable');
        }

        // Vérifier si storekeeper
        public function isStorekeeper(): bool
        {
            return $this->hasRole('storekeeper');
        }


}
