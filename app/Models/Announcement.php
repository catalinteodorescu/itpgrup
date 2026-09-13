<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Announcement extends Model
{
    use HasFactory;

    public const TYPE_INFO = 'info';
    public const TYPE_ATENTIE = 'atentie';
    public const TYPE_URGENT = 'urgent';

    protected $fillable = ['title', 'body', 'type', 'link_url', 'link_text', 'starts_at', 'ends_at'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function scopeActiveNow(Builder $query): Builder
    {
        return $query->where('starts_at', '<=', now())
            ->where(function (Builder $q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }

    public function isActiveNow(): bool
    {
        return $this->starts_at->lte(now()) && ($this->ends_at === null || $this->ends_at->gte(now()));
    }

    public function status(): string
    {
        return match (true) {
            $this->starts_at->isFuture() => 'programat',
            $this->ends_at !== null && $this->ends_at->isPast() => 'expirat',
            default => 'activ',
        };
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'programat' => 'Programat',
            'activ' => 'Activ',
            'expirat' => 'Expirat',
            default => ucfirst($status),
        };
    }

    public static function typeLabel(string $type): string
    {
        return match ($type) {
            self::TYPE_INFO => 'Informativ',
            self::TYPE_ATENTIE => 'Atenție',
            self::TYPE_URGENT => 'Urgent',
            default => ucfirst($type),
        };
    }

    /**
     * Clasele Tailwind pentru banda publică, în funcție de tip - refolosesc culorile
     * deja stabilite pentru cele 3 servicii (teal / chihlimbariu / cărămiziu).
     */
    public function bannerClasses(): string
    {
        return match ($this->type) {
            self::TYPE_ATENTIE => 'bg-amber text-ink',
            self::TYPE_URGENT => 'bg-brick text-white',
            default => 'bg-brand-500 text-white',
        };
    }
}
