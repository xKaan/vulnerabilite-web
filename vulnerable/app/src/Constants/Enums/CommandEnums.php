<?php

namespace App\Constants\Enums;

/**
 * Liste blanche des actions proposées sur la page /commande.
 * Aucune action ne passe par le shell.
 */
enum CommandEnums: string
{
    case ARTICLE_TOTAL = 'Total des ateliers';
}
