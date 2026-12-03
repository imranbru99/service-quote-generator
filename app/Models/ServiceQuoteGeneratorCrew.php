<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceQuoteGeneratorCrew extends Model
{
    protected $table = 'b0673_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'phone_no', 'active_crew', 'skill_name', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
