<?php

namespace App\Models;

use App\Models\humans;
use Illuminate\Database\Eloquent\Model;

class RFID extends Model
{
    protected $table = 'r_f_i_d_s';
    protected $fillable = ['rfid_tag', 'status'];

    public function humans()
    {
        return $this->belongsTo(
            humans::class,
            'rfid_tag',
            'rfid_tag'
        );
    }
}
