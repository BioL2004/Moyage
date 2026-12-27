<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property-read \App\Models\User|null $user
 * @method static Builder<static>|Marker newModelQuery()
 * @method static Builder<static>|Marker newQuery()
 * @method static Builder<static>|Marker privateFor(int $userId)
 * @method static Builder<static>|Marker public()
 * @method static Builder<static>|Marker query()
 * @method static \App\Models\Marker create(array $attributes = [])
 * @mixin \Eloquent
 */
class Marker extends Model
{
    protected $fillable = [
        'user_id', 'type', 'name', 'image', 'city', 'plz', 'street', 'nr',
        'lat', 'lng', 'bundesland', 'landkreis', 'from_d', 'to_d', 'link',
        'min_s', 'max_s', 'min_price', 'max_price', 'other_tags', 'event_types', 'description', 'hashtags',
    ];

    protected $casts = [
        'from_d'      => 'datetime',
        'to_d'        => 'datetime',
        'lat'         => 'float',
        'lng'         => 'float',
        'min_s'       => 'integer',
        'max_s'       => 'integer',
        'min_price'   => 'float',
        'max_price'   => 'float',
        'event_types' => 'array',
    ];

    // sorgt dafür, dass image_url automatisch im JSON landet
    protected $appends = ['image_url'];

    /**
     * @return BelongsTo<User, Marker>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function savedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'marker_saves')->withTimestamps();
    }

    /**
     * @param Builder<Marker> $query
     * @return Builder<Marker>
     */
    public function scopePublic(Builder $query): Builder
    {
        return $query->whereIn('type', ['activity', 'event']);
    }

    /**
     * @param Builder<Marker> $query
     * @return Builder<Marker>
     */
    public function scopePrivateFor(Builder $query, int $userId): Builder
    {
        return $query->where('type', 'private')->where('user_id', $userId);
    }

    public function getImageUrl(): ?string
    {
        if (!$this->image) {
            return null;
        }

        if ($this->type === 'private') {
            $filename = basename($this->image);
            return route('media.marker', ['userId' => $this->user_id, 'filename' => $filename]);
        }

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        return $disk->url($this->image);
    }

    /**
     * Accessor für automatisches image_url-Attribut im JSON-Output.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->getImageUrl();
    }
}
