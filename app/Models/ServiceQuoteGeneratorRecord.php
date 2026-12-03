<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceQuoteGeneratorRecord extends Model
{
    protected $table = 'b0673_record';

    protected $fillable = ['quote_no', 'prospect_name', 'margin_pct', 'reference_code', 'channel_name', 'location_name'];

    protected $casts = [];
}
