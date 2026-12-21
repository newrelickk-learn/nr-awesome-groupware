<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Domains\OrganizationUser\Models\Organization;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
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
        'organization_id',
        'phone',
        'employee_number',
        'job_title',
        'extension',
        'hired_at',
        'mobile_phone',
        'address',
        'birth_date',
        'emergency_contact_name',
        'emergency_contact_relation',
        'emergency_contact_phone',
        'avatar',
        'bio',
        'is_admin',
        'is_active',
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
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'hired_at' => 'date',
            'birth_date' => 'date',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'organization_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    /** 自分が長(leader)を務める組織のID一覧 */
    public function ledOrganizationIds(): array
    {
        return $this->organizations()->wherePivot('role', 'leader')->pluck('organizations.id')->all();
    }

    /** $other の所属組織で leader を務めている（=上長）か */
    public function isLeaderOf(self $other): bool
    {
        return $this->id !== $other->id
            && $other->organization_id !== null
            && in_array($other->organization_id, $this->ledOrganizationIds(), true);
    }
}
