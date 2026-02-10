<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Parking extends Model
{
use HasFactory;
protected $fillable = [
        'plate_number',
        'vehicle_type',
        'time_in',
        'time_out',
        'price',
        'status',
    ];
    public function checkout()
    {
        $timeIn = Carbon::parse($this->time_in);
        $timeOut = now();

        $durasiJam = $timeIn->diffInHours($timeOut);
        $durasiJam = max(1, $durasiJam); // minimal 1 jam

        $tarif = $this->vehicle_type === 'motor' ? 2000 : 5000;

        $this->update([
            'time_out' => $timeOut,
            'price' => $durasiJam * $tarif,
            'status' => 'out',
        ]);
    }
}
