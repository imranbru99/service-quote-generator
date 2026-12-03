<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceQuoteGeneratorCash extends Model
{
    protected $table = 'b0673_cash';

    protected $fillable = ['payer_name', 'issued_on', 'money_state', 'receipt_sent', 'approved_flag', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'receipt_sent' => 'boolean', 'approved_flag' => 'boolean'];
}
