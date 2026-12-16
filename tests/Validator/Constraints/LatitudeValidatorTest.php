<?php

declare(strict_types=1);

namespace AssoConnect\ValidatorBundle\Tests\Validator\Constraints;

use AssoConnect\ValidatorBundle\Test\ConstraintValidatorTestCase;
use AssoConnect\ValidatorBundle\Validator\Constraints\Latitude;
use AssoConnect\ValidatorBundle\Validator\Constraints\LatitudeValidator;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\Validator\Constraints\LessThanOrEqual;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Type;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * @extends ConstraintValidatorTestCase<LatitudeValidator>
 */
class LatitudeValidatorTest extends ConstraintValidatorTestCase
{
    protected function getConstraint(): Constraint
    {
        return new Latitude();
    }

    public function createValidator(): ConstraintValidator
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
            $this->validator->validate('91', $this->getConstraint());
            $this->validator->validate('', $this->getConstraint());
        } finally {
            restore_error_handler();
        }

        self::assertSame([], $deprecations);
    }

    public static function providerValidValues(): iterable
    {
        yield ['18'];
    }

    public static function providerInvalidValues(): iterable
    {
        // Skipped as it fails on lowest dependency mode
//        yield [
//            'hello',
//            Regex::REGEX_FAILED_ERROR,
//            'This value is not valid.',
//            [
//                '{{ pattern }}' => LatitudeValidator::REGEX,
//                '{{ value }}' => '"hello"',
//            ],
//        ];

        yield [
            '',
            NotBlank::IS_BLANK_ERROR,
            'This value should not be blank.',
        ];

        yield [
            42,
            Type::INVALID_TYPE_ERROR,
            'This value should be of type {{ type }}.',
            [
                '{{ value }}' => '42',
                '{{ type }}' => 'string',
            ],
        ];

        yield [
            '-91',
            GreaterThanOrEqual::TOO_LOW_ERROR,
            'This value should be greater than or equal to {{ compared_value }}.',
            [
                '{{ value }}' => '"-91"',
                '{{ compared_value }}' => '-90',
                '{{ compared_value_type }}' => 'int',
            ],
        ];

        yield [
            '91',
            LessThanOrEqual::TOO_HIGH_ERROR,
            'This value should be less than or equal to {{ compared_value }}.',
            [
                '{{ value }}' => '"91"',
                '{{ compared_value }}' => '90',
                '{{ compared_value_type }}' => 'int',
            ],
        ];
    }
}
