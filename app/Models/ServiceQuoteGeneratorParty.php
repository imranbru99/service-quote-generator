<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceQuoteGeneratorParty extends Model
{
    protected $table = 'b0673_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'location_name', 'handler_name', 'condition_note'];

    protected $casts = [];
}
