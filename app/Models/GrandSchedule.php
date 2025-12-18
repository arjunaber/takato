<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class GrandSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'day_type',
        'price',
        'status',
        'notes',
        'booked_email',
        'booked_phone',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // --- PERBAIKAN: KUNCI ARRAY DISESUAIKAN DENGAN ENUM DATABASE ---
    public static function dayTypes()
    {
        return [
            'weekday_weekend' => 'Weekday & Weekend',
            'special_event'   => 'Special Event'
        ];
    }

    public static function statuses()
    {
        return [
            'available' => 'Available',
            'booked'    => 'Booked',
            'event'     => 'Event / Blocked'
        ];
    }

    public static function getPriceForDate($date)
    {
        $carbonDate = Carbon::parse($date);
        // Harga default: Weekend 10jt, Weekday 6jt
        return $carbonDate->isWeekend() ? 10000000 : 6000000;
    }
}
