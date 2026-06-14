<?php

declare(strict_types=1);

namespace TestFixture\Php83Features;

/**
 * Fixture for the PHP 8.3 encoder smoke test.
 *
 * Exercises a 8.3-only language construct (typed class constant) to
 * verify that an encoder run with `php-target-version: '8.3'` actually
 * accepts source syntax that the previous '8.2' cap would have
 * rejected. If this file encodes cleanly, the 8.3 target works
 * end-to-end through both the action validator AND the bundled IonCube
 * encoder binary.
 */
final class Php83Features
{
    /**
     * Typed class constant — PHP 8.3+ syntax. The `string` type between
     * `const` and the identifier is what makes this a 8.3-only file.
     * On a 8.2-target encoder this is a parse error.
     */
    private const string TYPED_CONSTANT = 'PHP 8.3 typed class constant';

    public function getConstant(): string
    {
        return self::TYPED_CONSTANT;
    }
}
