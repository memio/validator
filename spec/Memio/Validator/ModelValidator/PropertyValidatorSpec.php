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

use Memio\Model\Property;
use Memio\Validator\ModelValidator;
use PhpSpec\ObjectBehavior;

class PropertyValidatorSpec extends ObjectBehavior
{
    function it_is_a_model_validator(): void
    {
        $this->shouldImplement(ModelValidator::class);
    }

    function it_supports_properties(Property $model): void
    {
        $this->supports($model)->shouldBe(true);
    }
}
