<?php

namespace App\Enums;

enum JiriStatus: string
{
    case Upcoming = 'upcoming';
    case Running = 'running';
    case Done = 'done';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return __('enums/jiri_status.'.$this->value);
    }
}
