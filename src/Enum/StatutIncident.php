<?php

namespace App\Enum;


enum StatutIncident: string
{
    case OUVERT = 'ouvert';
    case EN_INVESTIGATION = 'en_investigation';
    case EN_ATTENTE = 'en_attente';
    case RESOLU = 'resolu';
    case CLOTURE = 'cloture';
}
