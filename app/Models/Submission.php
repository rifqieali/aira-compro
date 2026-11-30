<?php

namespace App\Models;

use App\Enums\SubmissionType;
use Database\Factories\SubmissionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;

#[Fillable([
    'reference_code', 'type', 'full_name', 'phone', 'email',
    'company_name', 'role_title', 'target_area', 'message',
    'install_address', 'district', 'village', 'selected_package_name', 'notes',
    'ip_address',
])]
class Submission extends Model
{
    /** @use HasFactory<SubmissionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['type' => SubmissionType::class];
    }

    /**
     * Next code for the current year: `#ASA-{year}-{3-digit sequence}`.
     */
    public static function generateReferenceCode(): string
    {
        $prefix = '#ASA-'.now()->year.'-';

        $last = static::query()
            ->where('reference_code', 'like', $prefix.'%')
            ->orderByRaw('length(reference_code) desc')
            ->orderByDesc('reference_code')
            ->value('reference_code');

        $next = $last === null ? 1 : (int) substr($last, strlen($prefix)) + 1;

        return $prefix.str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Create a submission with a fresh reference code, retrying when a concurrent
     * request grabs the same code (the unique index is the real guard).
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function createWithReference(array $attributes): self
    {
        $attempts = 0;

        while (true) {
            try {
                return static::query()->create($attributes + ['reference_code' => static::generateReferenceCode()]);
            } catch (UniqueConstraintViolationException $e) {
                if (++$attempts >= 5) {
                    throw $e;
                }
            }
        }
    }
}
