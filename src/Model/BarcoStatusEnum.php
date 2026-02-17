<?php

namespace App\Model;

enum BarcoStatusEnum: string
{
    case CURSED = 'cursed';
    case DECEASED = 'deceased';
    case DESTROYED = 'destroyed';
}
