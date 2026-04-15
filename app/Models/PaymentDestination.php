<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentDestination extends Model
{
    public const TYPE_BANK = 'bank';

    public const TYPE_EWALLET = 'ewallet';

    protected $fillable = [
        'type',
        'name',
        'account_name',
        'account_number',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * @return array{banks: \Illuminate\Support\Collection<int, self>, ewallets: \Illuminate\Support\Collection<int, self>}
     */
    public static function activeLists(): array
    {
        $ordered = fn ($type) => static::query()
            ->where('type', $type)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return [
            'banks' => $ordered(self::TYPE_BANK),
            'ewallets' => $ordered(self::TYPE_EWALLET),
        ];
    }
}
