<?php

namespace App\Exceptions;
use RuntimeException;

abstract class BusinessRuleViolation extends RuntimeException
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /** Identifiant stable, lisible par une machine : le client se base dessus, jamais sur le message. */
    abstract public function errorCode(): string;

    /** @return array<string, mixed> Détails structurés exposés au client. */
    public function context(): array
    {
        return [];
    }
}

