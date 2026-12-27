<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 * @method static \Illuminate\Database\Eloquent\Builder|Post visibleFor(int $level)
 * @property int $id
 * @property int $user_id
 * @property string $filename
 * @property string $type
 * @property string|null $description
 * @property int $visibility_level
 * @property int $likes_count
 * @property int $comments_count
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $thumbnail_url
 * @property-read string $url
 * @property-read \App\Models\User $user
 * @method static Builder<static>|Post newModelQuery()
 * @method static Builder<static>|Post newQuery()
 * @method static Builder<static>|Post query()
 * @method static Builder<static>|Post whereCommentsCount($value)
 * @method static Builder<static>|Post whereCreatedAt($value)
 * @method static Builder<static>|Post whereDescription($value)
 * @method static Builder<static>|Post whereFilename($value)
 * @method static Builder<static>|Post whereId($value)
 * @method static Builder<static>|Post whereLikesCount($value)
 * @method static Builder<static>|Post whereType($value)
 * @method static Builder<static>|Post whereUpdatedAt($value)
 * @method static Builder<static>|Post whereUserId($value)
 * @method static Builder<static>|Post whereVisibilityLevel($value)
 * @mixin \Eloquent
 */
class Post extends Model
{
    /** @var array<int, string> */
    protected $fillable = [
        'user_id', 'filename', 'type', 'description', 'visibility_level',
    ];

    /**
     * @return BelongsTo<User, Post>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return string
     */
    public function getUrlAttribute(): string
    {
        return route('media.post', ['filename' => $this->filename]);
    }

    /**
     * @return string
     */
    public function getThumbnailUrlAttribute(): string
    {
        return route('media.post', ['filename' => $this->filename, 'thumb' => 1]);
    }

    /**
     * @param Builder $query
     * @param int $level
     * @return Builder
     */
    public function scopeVisibleFor(Builder $query, int $level): Builder
    {
        return $query->where('visibility_level', '<=', $level);
    }
}
