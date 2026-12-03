<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceQuoteGeneratorSupply extends Model
{
    protected $table = 'b0673_supply';

    protected $fillable = ['item_name', 'pack_qty', 'lead_days', 'preferred', 'quality_ok', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
