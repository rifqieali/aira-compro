<?php

namespace App\Models;

use Database\Factories\IspPackageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'price_idr', 'billing_period', 'device_range', 'speed_label', 'facilities', 'sort_order', 'is_active'])]
class IspPackage extends Model
{
    /** @use HasFactory<IspPackageFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price_idr' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Price before VAT, e.g. "Rp175.000".
     */
    public function formattedPrice(): string
    {
        return 'Rp'.number_format($this->price_idr, 0, ',', '.');
    }

    /**
     * @param  Builder<IspPackage>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order');
    }
}
