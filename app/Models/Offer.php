<?php

namespace App\Models;

use App\Enums\OfferContinent;
use App\Enums\OfferMediaType;
use App\Enums\OfferScope;
use App\Enums\OfferStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Offer extends Model
{
    protected $fillable = [
        'title',
        'description',
        'media_type',
        'image_path',
        'youtube_video_id',
        'scope',
        'continent',
        'expires_on',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'media_type' => OfferMediaType::class,
            'scope' => OfferScope::class,
            'continent' => OfferContinent::class,
            'status' => OfferStatus::class,
            'expires_on' => 'immutable_date',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isExpired(): bool
    {
        return $this->expires_on->toDateString() < self::todayForOffers();
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query
            ->where('status', OfferStatus::Published->value)
            ->where('expires_on', '>=', self::todayForOffers());
    }

    public function youtubeUrl(): ?string
    {
        return $this->youtube_video_id
            ? 'https://www.youtube.com/watch?v=' . $this->youtube_video_id
            : null;
    }

    private static function todayForOffers(): string
    {
        return now(config('offers.timezone'))->toDateString();
    }

    private static function expiringWindow(): array
    {
        $today = now(config('offers.timezone'))->startOfDay();

        return [
            $today->toDateString(),
            $today->copy()->addDays(3)->toDateString(),
        ];
    }

    public function isExpiringSoon(): bool
    {
        [$start, $end] = self::expiringWindow();
        $expiresOn = $this->expires_on->toDateString();

        return $this->status === OfferStatus::Published
            && $expiresOn >= $start
            && $expiresOn <= $end;
    }

    public function scopeExpiringSoon(Builder $query): Builder
    {
        return $query
            ->where('status', OfferStatus::Published->value)
            ->whereBetween('expires_on', self::expiringWindow());
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query
            ->where('status', OfferStatus::Published->value)
            ->where('expires_on', '<', self::todayForOffers());
    }

    public function youtubeEmbedUrl(): ?string
    {
        return $this->youtube_video_id
            ? 'https://www.youtube.com/embed/' . $this->youtube_video_id
            : null;
    }
}