<?php

namespace App\Enums;

/** Formule choisie : tarif par personne (shared) ou tarif du groupe privé (private). */
enum Formula: string
{
    case Shared = 'shared';
    case Exclusive = 'private';
}
