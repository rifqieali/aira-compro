<?php

namespace App\Models;

use Database\Factories\IspPackageSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['disclaimer_label', 'tax_notice', 'effective_date_label', 'service_area_text'])]
class IspPackageSetting extends Model
{
    /** @use HasFactory<IspPackageSettingFactory> */
    use HasFactory;

    /**
     * Singleton: the settings row always has id 1.
     */
    public static function current(): self
    {
        $settings = static::query()->firstOrCreate(['id' => 1]);

        return $settings->wasRecentlyCreated ? $settings->refresh() : $settings;
    }
}
