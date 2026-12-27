<?php

declare(strict_types=1);

namespace Fma\Tests\Unit\Auth;

use Fma\Auth\Password;
use PHPUnit\Framework\TestCase;

final class PasswordTest extends TestCase
{
    public function testDummyHashCostsTheSameAsARealOne(): void
    {
        $dummy = (new \ReflectionClassConstant(Password::class, 'DUMMY_HASH'))->getValue();
        self::assertIsString($dummy);
        $real = Password::hash('long-enough-1');
        // Same algorithm and parameters as a stored hash: verifying either takes as long.
        self::assertSame(password_get_info($real), password_get_info($dummy));
        self::assertFalse(Password::verify('long-enough-1', $dummy));
        self::assertTrue(Password::verify('long-enough-1', $real));
    }

    public function testUnknownUserIsRejectedAfterARealHashCheck(): void
    {
        self::assertFalse(Password::verify('long-enough-1', null));

        // Same work as a wrong password; a skipped check would be ~1000 times faster.
        $real = Password::hash('long-enough-1');
        $wrong = self::fastest(static fn() => Password::verify('wrong-password', $real));
        $unknown = self::fastest(static fn() => Password::verify('wrong-password', null));
        self::assertGreaterThan($wrong / 4, $unknown);
    }

    public function testRejectsOtherHashAlgorithms(): void
    {
        self::assertFalse(Password::verify('long-enough-1', password_hash('long-enough-1', PASSWORD_BCRYPT, ['cost' => 4])));
    }

    /** @param callable(): bool $check */
    private static function fastest(callable $check): int
    {
        $times = [];
        for ($i = 0; $i < 5; ++$i) {
            $start = hrtime(true);
            $check();
            $times[] = hrtime(true) - $start;
        }

        return min($times);
    }
}
