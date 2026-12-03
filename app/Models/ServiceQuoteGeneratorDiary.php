<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceQuoteGeneratorDiary extends Model
{
    protected $table = 'b0673_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'attachment_ref', 'cost_impact', 'public_flag', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
