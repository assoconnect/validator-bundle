<?php

declare(strict_types=1);

namespace AssoConnect\ValidatorBundle\Validator\Constraints;

use AssoConnect\ValidatorBundle\Dto\ValidatorAndConstraint;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\NotBlankValidator;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

abstract class ComposeValidator extends ConstraintValidator
{
    /**
     * @return class-string<Constraint>
     */
    abstract protected function getSupportedConstraint(): string;

    /**
     * @return list<ValidatorAndConstraint>
     */
    abstract protected function getValidatorsAndConstraints(mixed $value, Constraint $constraint): array;

    abstract protected function isEmptyStringAccepted(): bool;

    /**
     * Used when value type is not accepted by the recursive constraints used in validate() method
     */
    protected function sanitizeValue(mixed $value): mixed
    {
        return $value;
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        $supportedConstraint = $this->getSupportedConstraint();
        if (get_class($constraint) !== $supportedConstraint) {
            throw new UnexpectedTypeException($constraint, $supportedConstraint);
        }

        if ($value === null) {
            return;
        }

        if ($value === '') {
            if (!$this->isEmptyStringAccepted()) {
                $this->validateWith(new NotBlankValidator(), $value, new NotBlank());
            }
            return;
        }

        $value = $this->sanitizeValue($value);
        $validatorAndConstraints = $this->getValidatorsAndConstraints($value, $constraint);

        foreach ($validatorAndConstraints as $validatorAndConstraint) {
            $this->validateWith(
                $validatorAndConstraint->getValidator(),
                $value,
                $validatorAndConstraint->getConstraint(),
            );
        }
    }

    /**
     * Symfony 8.1 runs a validator in a context with validateInContext() and deprecates initialize().
     * The initialize() fallback goes with Symfony 7 support.
     */
    private function validateWith(ConstraintValidator $validator, mixed $value, Constraint $constraint): void
    {
        if (method_exists($validator, 'validateInContext')) {
            $validator->validateInContext($value, $constraint, $this->context);

            return;
        }

        $validator->initialize($this->context);
        $validator->validate($value, $constraint);
    }
}
