<?php

namespace App\Models;

use Database\Factories\JiriFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jiri extends Model
{
    /** @use HasFactory<JiriFactory> */
    use HasFactory, HasUuids, SoftDeletes;
}
