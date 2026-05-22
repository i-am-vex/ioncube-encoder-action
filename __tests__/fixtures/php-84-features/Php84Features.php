<?php

declare(strict_types=1);

namespace TestFixture\Php84Features;

/**
 * Fixture for the PHP 8.4 encoder smoke test.
 *
 * Exercises property hooks (PHP 8.4-only syntax) to verify that an
 * encoder run with `php-target-version: '8.4'` actually accepts source
 * syntax the 8.3 target would have rejected. If this file encodes
 * cleanly, the 8.4 target works end-to-end through both the action
 * validator AND the bundled IonCube encoder binary.
 *
 * Pairs with __tests__/fixtures/php-83-features/Php83Features.php
 * (typed class constants) to validate both new targets independently.
 */
final class Php84Features
{
    public function __construct(public readonly string $source) {}

    /**
     * Property hook — PHP 8.4+ syntax. The `{ get => ... }` block
     * after the property declaration is what makes this a 8.4-only
     * file. On a 8.3-or-earlier target encoder this is a parse error.
     */
    public string $computed {
        get => strtoupper($this->source);
    }
}
