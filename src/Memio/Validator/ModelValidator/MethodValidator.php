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

use Memio\Model\Method;
use Memio\Validator\Constraint;
use Memio\Validator\ConstraintValidator;
use Memio\Validator\ModelValidator;
use Memio\Validator\ViolationCollection;

class MethodValidator implements ModelValidator
{
    private readonly ConstraintValidator $constraintValidator;

    public function __construct(
        private readonly ArgumentValidator $argumentValidator,
        private readonly CollectionValidator $collectionValidator,
    ) {
        $this->constraintValidator = new ConstraintValidator();
    }

    public function add(Constraint $constraint): void
    {
        $this->constraintValidator->add($constraint);
    }

    public function supports($model): bool
    {
        return $model instanceof Method;
    }

    public function validate($model): ViolationCollection
    {
        if (!$this->supports($model)) {
            return new ViolationCollection();
        }
        $violationCollection = $this->constraintValidator->validate($model);
        $arguments = $model->arguments;
        $violationCollection->merge($this->collectionValidator->validate($arguments));
        foreach ($arguments as $argument) {
            $violationCollection->merge($this->argumentValidator->validate($argument));
        }

        return $violationCollection;
    }
}
