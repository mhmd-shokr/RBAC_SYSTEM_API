<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable,HasApiTokens;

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

    public function roles():BelongsToMany{
        return $this->belongsToMany(Role::class);
    }

    public function permissions():BelongsToMany{
        return $this->belongsToMany( permission::class);
    }
    

    //helper function
    //prevent dublication
    public function getAllPermissions(){
        $directPermission=$this->permissions->pluck('name')->toArray();
        $rolePermissions=$this->roles->flatMap(fn($role)=>$role->permission->pluck('name'))->toArray();
        return array_unique(array_merge($directPermission,$rolePermissions));
    }

    public function hasPermissions(array $permissions) :bool{
        return !empty(array_intersect($this->getAllPermissions,$permissions));
    }
}