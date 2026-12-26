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

use Memio\Model\Constant;
use Memio\Model\Enum;
use Memio\Model\Method;
use Memio\Validator\Constraint;
use Memio\Validator\Exception\InvalidModelException;
use Memio\Validator\ModelValidator;
use Memio\Validator\ModelValidator\ArgumentValidator;
use Memio\Validator\ModelValidator\CollectionValidator;
use Memio\Validator\ModelValidator\ConstantValidator;
use Memio\Validator\ModelValidator\MethodValidator;
use Memio\Validator\Violation\SomeViolation;
use Memio\Validator\ViolationCollection;
use PhpSpec\ObjectBehavior;

class EnumValidatorSpec extends ObjectBehavior
{
    function let(
        CollectionValidator $collectionValidator,
        MethodValidator $methodValidator,
    ): void {
        $this->beConstructedWith($collectionValidator, $methodValidator);
    }

    function it_is_a_model_validator(): void
    {
        $this->shouldImplement(ModelValidator::class);
    }

    function it_supports_enums(Enum $model): void
    {
        $this->supports($model)->shouldBe(true);
    }

    function it_also_validates_methods(
        CollectionValidator $collectionValidator,
        MethodValidator $methodValidator,
        Enum $model,
        Method $method,
    ): void {
        $cases = [];
        $constants = [];
        $contracts = [];
        $methods = [$method];
        $violationCollection1 = new ViolationCollection();
        $violationCollection2 = new ViolationCollection();
        $violationCollection3 = new ViolationCollection();
        $violationCollection4 = new ViolationCollection();

        $model->getName()->willReturn('Symfony\Component\HttpKernel\HttpKernelInterface');
        $collectionValidator->validate($cases)->willReturn(new ViolationCollection());
        $collectionValidator->validate($constants)->willReturn($violationCollection1);
        $collectionValidator->validate($contracts)->willReturn($violationCollection2);
        $collectionValidator->validate($methods)->willReturn($violationCollection3);
        $methodValidator->validate($method)->willReturn($violationCollection4);

        $this->validate($model);
    }

    function it_also_validates_constants(Constraint $constraint): void
    {
        $child = new Constant('MY_CONSTANT', '1');
        $constraint->validate($child)->willReturn(new SomeViolation('Invalid constant'));
        $childValidator = new ConstantValidator();
        $childValidator->add($constraint->getWrappedObject());
        $collectionValidator = new CollectionValidator();
        $this->beConstructedWith(
            $collectionValidator,
            new MethodValidator(new ArgumentValidator(), $collectionValidator),
            $childValidator,
        );

        $this->validate((new Enum('Vendor\Project\MyStructure'))->addConstant($child))
            ->shouldThrow(InvalidModelException::class)->duringRaise();
    }
}
