<?php

namespace App\Models;

use Database\Factories\DestinationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * @property array{musala?: bool, toilet?: bool, parking?: bool, car_access?: bool, kid_friendly?: bool, notes?: string}|null $facilities
 */
#[Fillable([
    'regency_id',
    'category_id',
    'name',
    'slug',
    'description',
    'address',
    'ticket_price',
    'opening_hours',
    'road_access',
    'facilities',
    'local_rules',
    'transport_guide',
    'latitude',
    'longitude',
    'image',
])]
#[RouteKey('slug')]
class Destination extends Model
{
    /** @use HasFactory<DestinationFactory> */
    use HasFactory;

    /**
     * Supported boolean keys stored in the facilities JSON attribute.
     *
     * @var array<int, string>
     */
    public const array FACILITY_KEYS = [
        'musala',
        'toilet',
        'parking',
        'car_access',
        'kid_friendly',
    ];

    /**
     * Display labels for each public facility key.
     *
     * @var array{musala: string, toilet: string, parking: string, car_access: string, kid_friendly: string}
     */
    public const array FACILITY_LABELS = [
        'musala' => 'Ada Musala',
        'toilet' => 'Ada Toilet',
        'parking' => 'Area Parkir',
        'car_access' => 'Akses Mobil',
        'kid_friendly' => 'Ramah Keluarga',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /**
     * Get the regency or city where this destination is located.
     *
     * @return BelongsTo<Regency, $this>
     */
    public function regency(): BelongsTo
    {
        return $this->belongsTo(Regency::class);
    }

    /**
     * Get the tourism category for this destination.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Determine whether a specific public facility is available.
     */
    public function hasFacility(string $facility): bool
    {
        if (! in_array($facility, self::FACILITY_KEYS, true)) {
            return false;
        }

        return (bool) ($this->facilities[$facility] ?? false);
    }

    /**
     * Extract an integer Rupiah estimate of standard domestic entry cost from ticket_price.
     */
    public function estimatedTicketPrice(): int
    {
        $ticketText = trim($this->ticket_price);

        if ($ticketText === '') {
            return 0;
        }

        if (preg_match('/(?:Rp|IDR)\s*([\d.]+)\s*\([^)]*(?:Dewasa|Umum)[^)]*\)/i', $ticketText, $labeledMatch) === 1) {
            return (int) str_replace('.', '', $labeledMatch[1]);
        }

        $baseText = Str::before($ticketText, '(');

        if (stripos($baseText, 'gratis') !== false) {
            return 0;
        }

        if (preg_match_all('/(?:Rp|IDR)\s*([\d.]+)/i', $baseText, $currencyMatches) > 0) {
            $amounts = array_map(
                static fn (string $raw): int => (int) str_replace('.', '', $raw),
                $currencyMatches[1]
            );

            return max($amounts);
        }

        if (preg_match_all('/\b(\d{1,3}(?:\.\d{3})+|\d{3,})\b/', $baseText, $numericMatches) > 0) {
            $amounts = array_map(
                static fn (string $raw): int => (int) str_replace('.', '', $raw),
                $numericMatches[1]
            );

            return max($amounts);
        }

        return 0;
    }

    /**
     * Format the estimated entry ticket price for display.
     */
    public function formattedEstimatedTicket(): string
    {
        $amount = $this->estimatedTicketPrice();

        if ($amount === 0) {
            return 'Gratis';
        }

        return 'Rp '.number_format($amount, 0, ',', '.');
    }

    /**
     * Resolve an accessible URL when a local or external image exists.
     */
    public function resolvedImageUrl(): ?string
    {
        if ($this->image === null || $this->image === '') {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        $relativePath = ltrim($this->image, '/');

        if (file_exists(public_path($relativePath))) {
            return asset($relativePath);
        }

        if (Storage::disk('public')->exists($relativePath)) {
            return asset('storage/'.$relativePath);
        }

        return null;
    }

    /**
     * Scope destinations that provide a specific public facility.
     *
     * @param  Builder<Destination>  $query
     */
    #[Scope]
    protected function withFacility(Builder $query, string $facility): void
    {
        if (! in_array($facility, self::FACILITY_KEYS, true)) {
            throw new InvalidArgumentException("Unsupported facility key [{$facility}].");
        }

        $query->where("facilities->{$facility}", true);
    }
}
