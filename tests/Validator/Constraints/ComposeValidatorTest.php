<?php

declare(strict_types=1);

namespace AssoConnect\ValidatorBundle\Tests\Validator\Constraints;

use AssoConnect\ValidatorBundle\Validator\Constraints\ComposeValidator;
use AssoConnect\ValidatorBundle\Validator\Constraints\Latitude;
use AssoConnect\ValidatorBundle\Validator\Constraints\LatitudeValidator;
use Symfony\Component\Validator\ConstraintValidatorInterface;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;

/**
 * Runs ComposeValidator through LatitudeValidator, whose composed validators cover both the loop and the empty string.
 *
 * @extends ConstraintValidatorTestCase<ComposeValidator>
 */
class ComposeValidatorTest extends ConstraintValidatorTestCase
{
    protected function createValidator(): ConstraintValidatorInterface
    {
        return new LatitudeValidator();
    }

    public function testTheComposedValidatorsRaiseNoDeprecation(): void
    {
        $deprecations = [];
        set_error_handler(static function (int $level, string $message) use (&$deprecations): bool {
            $deprecations[] = $message;

            return true;
        }, E_USER_DEPRECATED);
        try {
            $this->validator->validate('91', new Latitude());
            $this->validator->validate('', new Latitude());
        } finally {
            restore_error_handler();
        }

        self::assertSame([], $deprecations);
    }
}
