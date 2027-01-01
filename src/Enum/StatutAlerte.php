<?php

namespace App\Enum;


enum StatutAlerte: string
{
    case NOUVELLE = 'nouvelle';
    case EN_COURS = 'en_cours';
    case QUALIFIEE = 'qualifiee';
    case CONVERTIE = 'convertie';
    case REJETEE = 'rejetee';
}
