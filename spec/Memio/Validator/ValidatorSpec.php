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

namespace spec\Memio\Validator;

use Memio\Model\Argument;
use Memio\Validator\Exception\InvalidModelException;
use Memio\Validator\ModelValidator;
use Memio\Validator\Violation\SomeViolation;
use Memio\Validator\ViolationCollection;
use PhpSpec\ObjectBehavior;

class ValidatorSpec extends ObjectBehavior
{
    function let(ModelValidator $modelValidator): void
    {
        $this->add($modelValidator);
    }

    function it_is_silent_if_no_model_validator_supports_the_given_model(
        Argument $model,
        ModelValidator $modelValidator,
    ): void {
        $modelValidator->supports($model)->willReturn(false);

        $this->validate($model);
    }

    function it_is_silent_with_valid_models(
        Argument $model,
        ModelValidator $modelValidator,
    ): void {
        $violationCollection = new ViolationCollection();

        $modelValidator->supports($model)->willReturn(true);
        $modelValidator->validate($model)->willReturn($violationCollection);

        $this->validate($model);
    }

    function it_throws_an_exception_when_a_model_validator_fails(
        Argument $model,
        ModelValidator $modelValidator,
    ): void {
        $violationCollection = new ViolationCollection();
        $violationCollection->add(new SomeViolation('Invalid model'));

        $modelValidator->supports($model)->willReturn(true);
        $modelValidator->validate($model)->willReturn($violationCollection);

        $this->shouldThrow(
            InvalidModelException::class,
        )->duringValidate($model);
    }
}
