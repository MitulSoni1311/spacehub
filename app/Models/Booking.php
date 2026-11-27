<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Carbon\CarbonInterface;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @method static Builder<Booking> active()
 * @method static Builder<Booking> confirmed()
 * @method static Builder<Booking> cancelled()
 * @method static Builder<Booking> forRoom(int|Room $room)
 * @method static Builder<Booking> overlapping(CarbonInterface|string $start, CarbonInterface|string $end)
 * @method static Builder<Booking> onDate(CarbonInterface|string $date)
 * @method static Builder<Booking> orderedByStart()
 */
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'room_id',
        'title',
        'booked_by',
        'start_time',
        'end_time',
        'attendee_count',
        'series_id',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'attendee_count' => 'integer',
            'status' => BookingStatus::class,
            'cancelled_at' => 'datetime',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function isConfirmed(): bool
    {
        return $this->status === BookingStatus::Confirmed;
    }

    public function isCancelled(): bool
    {
        return $this->status === BookingStatus::Cancelled;
    }

    /**
     * Active bookings are the ones that block room availability.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', BookingStatus::Confirmed);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', BookingStatus::Confirmed);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', BookingStatus::Cancelled);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeForRoom(Builder $query, int|Room $room): Builder
    {
        $roomId = $room instanceof Room ? $room->id : $room;

        return $query->where('room_id', $roomId);
    }

    /**
     * Half-open overlap: [start, end). Adjacent slots do not match.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeOverlapping(
        Builder $query,
        CarbonInterface|string $start,
        CarbonInterface|string $end,
    ): Builder {
        return $query
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start);
    }

    /**
     * Same-day day view: bookings whose start falls on the given calendar date
     * in the application timezone (start_time is stored/app-interpreter per config).
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeOnDate(Builder $query, CarbonInterface|string $date): Builder
    {
        return $query->whereDate('start_time', $date);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeOrderedByStart(Builder $query): Builder
    {
        return $query->orderBy('start_time');
    }
}
