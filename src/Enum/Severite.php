<?php
namespace App\Enum;

enum Severite: string
{
    case FAIBLE = 'faible';
    case MOYENNE = 'moyenne';
    case ELEVEE = 'elevee';
    case CRITIQUE = 'critique';
}
