<?php

namespace App\Enum;

enum TaskStatus: string
{
    case TODO = 'à faire';
    case IN_PROGRESS = 'en cours';
    case DONE = 'terminé';
}
