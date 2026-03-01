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

namespace spec\Memio\Validator\ModelValidator;

use Memio\Model\Method;
use Memio\Validator\ModelValidator;
use Memio\Validator\ModelValidator\ArgumentValidator;
use Memio\Validator\ModelValidator\CollectionValidator;
use Memio\Validator\ViolationCollection;
use PhpSpec\ObjectBehavior;

class MethodValidatorSpec extends ObjectBehavior
{
    function let(
        ArgumentValidator $argumentValidator,
        CollectionValidator $collectionValidator,
    ): void {
        $this->beConstructedWith($argumentValidator, $collectionValidator);
    }

    function it_is_a_model_validator(): void
    {
        $this->shouldImplement(ModelValidator::class);
    }

    function it_supports_methods(Method $model): void
    {
        $this->supports($model)->shouldBe(true);
    }

    function it_also_validates_arguments(
        ArgumentValidator $argumentValidator,
        CollectionValidator $collectionValidator,
        Method $model,
    ): void {
        $arguments = [];
        $violationCollection1 = new ViolationCollection();
        $violationCollection2 = new ViolationCollection();

        $collectionValidator->validate($arguments)->willReturn(
            $violationCollection1,
        );
        $argumentValidator->validate($arguments)->willReturn(
            $violationCollection2,
        );

        $this->validate($model);
    }
}
