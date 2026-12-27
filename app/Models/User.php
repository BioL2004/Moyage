<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Marker;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @method static \App\Models\User create(array $attributes = [])
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post> $posts
 * @property-read int|null $posts_count
 * @property-read \App\Models\UserProfile|null $profile
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Relationship> $relationships
 * @property-read int|null $relationships_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    /**
     * Die Attribute, die massenweise zugewiesen werden können.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Die Attribute, die für Serialisierung (z.B. API) versteckt werden sollen.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
    * @return void
    */
    protected static function booted(): void
    {
        static::created(function (User $user) {
            $user->profile()->create([
                'darkmode' => false,
                'font' => 'Standard',
                'business' => false,
            ]);
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * User und Relationship
     * * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\UserProfile, \App\Models\User>
     */
    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class, 'user_id');
    }

    /**
    * @return \Illuminate\Database\Eloquent\Relation\HasMany<\App\Models\Relationship, \App\Models\User>
    **/
    public function relationships(): HasMany
    {
        return $this->hasMany(Relationship::class, 'user_id');
    }

    /**
    * @return HasMany<\App\Models\Post>
    **/
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function savedMarkers(): BelongsToMany
    {
        return $this->belongsToMany(Marker::class, 'marker_saves')->withTimestamps();
    }

    /**
     * Profilbild für MediaController.
     */
    public function getAvatarUrl(): string
    {
        if (!$this->id) {
            return asset('images/default-avatar.svg');
        }

        $fileName = ($this->profile && $this->profile->avatar)
                    ? $this->profile->avatar
                    : 'default-avatar.svg';

        return route('media.user', [
            'user' => $this->id,
            'file' => $fileName,
        ]);
    }

    /**
     * URL des Hintergrundbilds.
     */
    public function getBackgroundUrl(): string
    {
        if (!$this->id) {
            return asset('images/default-background.svg');
        }

        $fileName = ($this->profile && $this->profile->background)
                    ? $this->profile->background
                    : 'default-background.svg';

        return route('media.user', [
            'user' => $this->id,
            'file' => $fileName,
        ]);
    }
}
