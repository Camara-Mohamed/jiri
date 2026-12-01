<?php

namespace App\Enums;

enum ContactRole: string
{
    case Evaluated = 'evaluated';
    case Evaluator = 'evaluator';

    public function label(): string
    {
        return __('enums/contact_role.'.$this->value);
    }
}
