<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'number', 'user_id', 'customer_name', 'phone', 'email', 'city', 'address', 'notes',
        'status', 'payment_method', 'payment_status', 'payment_reference',
        'subtotal', 'shipping_fee', 'total',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_method' => PaymentMethod::class,
            'payment_status' => PaymentStatus::class,
            'subtotal' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'confirmation_sent_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Génère un numéro unique BZ-AAAAMMJJ-XXXXX. */
    public static function generateNumber(): string
    {
        // Alphabet sans caractères ambigus (0/O, 1/I/L) pour faciliter la saisie au téléphone.
        $alphabet = '23456789ABCDEFGHJKMNPQRSTUVWXYZ';

        do {
            $suffix = '';
            for ($i = 0; $i < 5; $i++) {
                $suffix .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
            $number = 'BZ-'.now()->format('Ymd').'-'.$suffix;
        } while (static::where('number', $number)->exists());

        return $number;
    }

    /** Lien signé (sans compte) vers la page de suivi. */
    public function trackingUrl(): string
    {
        return URL::signedRoute('tracking.show', ['order' => $this->number]);
    }

    public function scopeAwaitingConfirmationEmail(Builder $query): Builder
    {
        return $query->whereNull('confirmation_sent_at')
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->where('confirmation_attempts', '<', config('shop.confirmation_max_attempts'));
    }

    public function scopeRevenue(Builder $query): Builder
    {
        return $query->where('status', '!=', OrderStatus::Cancelled->value);
    }

    public function itemsCount(): int
    {
        return (int) ($this->relationLoaded('items') ? $this->items->sum('quantity') : $this->items()->sum('quantity'));
    }

    /** Date de passage à une étape donnée (pour la frise). */
    public function dateForStatus(OrderStatus $status): ?Carbon
    {
        return match ($status) {
            OrderStatus::Pending => $this->created_at,
            OrderStatus::Confirmed => $this->confirmed_at,
            OrderStatus::Shipped => $this->shipped_at,
            OrderStatus::Delivered => $this->delivered_at,
            OrderStatus::Cancelled => $this->cancelled_at,
        };
    }

    public function hasReachedStatus(OrderStatus $status): bool
    {
        if ($this->status === OrderStatus::Cancelled) {
            return $this->dateForStatus($status) !== null;
        }
        $timeline = OrderStatus::timeline();

        return array_search($this->status, $timeline, true) >= array_search($status, $timeline, true);
    }
}
