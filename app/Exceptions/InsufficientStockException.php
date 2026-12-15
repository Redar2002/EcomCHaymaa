<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(
        public readonly string $productName,
        public readonly string $size,
        public readonly int $available,
    ) {
        parent::__construct($available > 0
            ? "Stock insuffisant pour « {$productName} » (taille {$size}) : il ne reste que {$available} pièce(s)."
            : "« {$productName} » (taille {$size}) n'est plus disponible.");
    }
}
