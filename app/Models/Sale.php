<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['brand_id', 'product', 'quantity', 'unit_price_cents', 'sold_on'])]
class Sale extends Model
{
    use HasFactory;

    /** Keep SQLite date keys in YYYY-MM-DD format for range queries and grouping. */
    protected function soldOn(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value): ?CarbonImmutable => $value ? CarbonImmutable::parse($value) : null,
            set: fn (mixed $value): string => CarbonImmutable::parse($value)->toDateString(),
        );
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
}
