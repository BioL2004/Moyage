<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use App\Support\MediaPath;
use Illuminate\Support\Collection;
use App\Models\Relationship;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $user_id
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $bundesland
 * @property string|null $landkreis
 * @property bool $darkmode
 * @property string $font
 * @property bool $is_business
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Relationship> $relationships
 * @property-read int|null $relationships_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile whereBundesland($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile whereDarkmode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile whereFont($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile whereIsBusiness($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile whereLandkreis($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserProfile whereUserId($value)
 * @mixin \Eloquent
 */
class UserProfile extends Model
{
    protected $table = 'user_profiles';

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'city',
        'darkmode',
        'font',
        'avatar',
        'background',
        'is_business',
    ];

    protected $casts = [
        'darkmode' => 'boolean',
        'is_business' => 'boolean',
        'preferences' => 'array',
    ];

    /**
     * Relation zum User.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\User, \App\Models\UserProfile>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getAvatarUrl(): string
    {
        $rel = "user_data/avatars/user_{$this->user_id}.webp";
        if (Storage::disk('public')->exists($rel)) {
            return asset("storage/{$rel}") . '?v=' . Storage::disk('public')->lastModified($rel);
        }
        return asset('user_data/avatars/default-avatar.webp');
    }

    public function getBackgroundUrl(): string
    {
        $rel = "user_data/backgrounds/user_{$this->user_id}.webp";

        if (Storage::disk('public')->exists($rel)) {
            return asset("storage/{$rel}") . '?v=' . Storage::disk('public')->lastModified($rel);
        }

        return asset('user_data/defaults/default-background.webp');
    }

    public function avatarHistory(): Collection
    {
        $historyDir = MediaPath::avatarHistoryDir($this->user_id);

        if (!Storage::disk('private')->exists($historyDir)) {
            return collect();
        }

        return collect(Storage::disk('private')->files($historyDir))->sortDesc();
    }

    public function backgroundHistory(): Collection
    {
        $historyDir = MediaPath::backgroundHistoryDir($this->user_id);

        if (!Storage::disk('private')->exists($historyDir)) {
            return collect();
        }

        return collect(Storage::disk('private')->files($historyDir))->sortDesc();
    }

    /**
     * gewählten Schriftart aus JSON-Datei.
     *
     * @return array{name: string, url: string|null}
     */
    public function getFontDetails(): array
    {
        $default = ['name' => 'Outfit', 'url' => null];
        $jsonPath = public_path('json/general/fonts/fonts.json');

        if (!file_exists($jsonPath)) {
            \Illuminate\Support\Facades\Log::error("Fonts-Fehler: Datei nicht gefunden unter: " . $jsonPath);
            return $default;
        }

        $content = file_get_contents($jsonPath);
        $fonts = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            \Illuminate\Support\Facades\Log::error("Fonts-Fehler: JSON Syntax Error.");
            return $default;
        }

        $dbFont = trim($this->font);

        foreach ($fonts as $font) {
            if (isset($font['name']) && trim($font['name']) === $dbFont) {
                return [
                    'name' => $font['name'],
                    'url'  => $font['url'] ?? null,
                ];
            }
        }

        return $default;
    }

    /**
    * @param User $targetUser
    * @return int
    */
    public function getRelationshipLevelWith(User $targetUser): int
    {
        //Owner
        if ($this->id === $targetUser->id) {
            return 5;
        }

        /** @var Relationship|null $rel */
        $rel = $this->relationships()->where('target_id', $targetUser->id)->first();

        if (!$rel) {
            return 1;
        }

        return match ($rel->type) {
            'family'     => 4,
            'friend'     => 3,
            'subscriber' => 2,
            default      => 1
        };
    }

    /**
    * Abonnent?
    */
    public function isSubscribedTo(User $target): bool
    {
        return $this->relationships()
            ->where('target_id', $target->id)
            ->exists();
    }

    /**
    * Freund?
    */
    public function isFriendsWith(User $target): bool
    {
        return $this->relationships()
            ->where('target_id', $target->id)
            ->whereIn('type', ['friend', 'family'])
            ->exists();
    }

    /**
    * Familie?
    */
    public function isFamilyWith(User $target): bool
    {
        return $this->relationships()
            ->where('target_id', $target->id)
            ->where('type', 'family')
            ->exists();
    }

    /**
    * @return HasMany<Relationship, UserProfile>
    */
    public function relationships(): HasMany
    {
        return $this->hasMany(Relationship::class, 'user_id');
    }
}
