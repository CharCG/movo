<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Vendor = 'vendor';
    case Customer = 'customer';

    public function label(): string
    {
        return __('nav.roles.'.$this->value);
    }
}
