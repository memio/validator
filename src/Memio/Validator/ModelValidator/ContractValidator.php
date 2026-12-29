<?php

declare(strict_types=1);

/*
 * This file is part of the memio/validator package.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Memio\Validator\ModelValidator;

use Memio\Model\Contract;
use Memio\Validator\Constraint;
use Memio\Validator\ConstraintValidator;
use Memio\Validator\ModelValidator;
use Memio\Validator\ViolationCollection;

class ContractValidator implements ModelValidator
{
    private readonly ConstraintValidator $constraintValidator;

    public function __construct(
        private readonly CollectionValidator $collectionValidator,
        private readonly MethodValidator $methodValidator,
        private readonly ConstantValidator $constantValidator = new ConstantValidator(),
        private readonly PropertyValidator $propertyValidator = new PropertyValidator(),
    ) {
        $this->constraintValidator = new ConstraintValidator();
    }

    public function add(Constraint $constraint): void
    {
        $this->constraintValidator->add($constraint);
    }

    public function supports($model): bool
    {
        return $model instanceof Contract;
    }

    public function validate($model): ViolationCollection
    {
        if (!$this->supports($model)) {
            return new ViolationCollection();
        }
        $violationCollection = $this->constraintValidator->validate($model);
        $violationCollection->merge($this->collectionValidator->validate($model->constants));
        foreach ($model->constants as $constant) {
            $violationCollection->merge($this->constantValidator->validate($constant));
        }
        $violationCollection->merge($this->collectionValidator->validate($model->contracts));
        $violationCollection->merge($this->collectionValidator->validate($model->properties));
        foreach ($model->properties as $property) {
            $violationCollection->merge($this->propertyValidator->validate($property));
        }
        $methods = $model->methods;
        $violationCollection->merge($this->collectionValidator->validate($methods));
        foreach ($methods as $method) {
            $violationCollection->merge($this->methodValidator->validate($method));
        }

        return $violationCollection;
    }
}
