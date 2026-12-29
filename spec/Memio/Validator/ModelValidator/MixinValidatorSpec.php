<?php

declare(strict_types=1);

/*
 * This file is part of the memio/model package.
 *
 * (c) Loïc Faugeron <faugeron.loic@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace spec\Memio\Validator\ModelValidator;

use Memio\Model\Constant;
use Memio\Model\Method;
use Memio\Model\Mixin;
use Memio\Model\Objekt;
use Memio\Model\Property;
use Memio\Validator\Constraint;
use Memio\Validator\Exception\InvalidModelException;
use Memio\Validator\ModelValidator;
use Memio\Validator\ModelValidator\ArgumentValidator;
use Memio\Validator\ModelValidator\CollectionValidator;
use Memio\Validator\ModelValidator\ConstantValidator;
use Memio\Validator\ModelValidator\MethodValidator;
use Memio\Validator\ModelValidator\PropertyValidator;
use Memio\Validator\Violation\SomeViolation;
use PhpSpec\ObjectBehavior;

class MixinValidatorSpec extends ObjectBehavior
{
    private CollectionValidator $collectionValidator;
    private ConstantValidator $constantValidator;
    private MethodValidator $methodValidator;
    private PropertyValidator $propertyValidator;

    function let(): void
    {
        $this->collectionValidator = new CollectionValidator();
        $this->constantValidator = new ConstantValidator();
        $this->methodValidator = new MethodValidator(new ArgumentValidator(), $this->collectionValidator);
        $this->propertyValidator = new PropertyValidator();

        $this->beConstructedWith(
            $this->collectionValidator,
            $this->methodValidator,
            $this->constantValidator,
            $this->propertyValidator,
        );
    }

    function it_is_a_model_validator(): void
    {
        $this->shouldImplement(ModelValidator::class);
    }

    function it_supports_mixins(): void
    {
        $this->supports(new Mixin('Vendor\Project\HasName'))->shouldBe(true);
        $this->supports(new Objekt('Vendor\Project\User'))->shouldBe(false);
    }

    function it_validates_mixins(Constraint $constraint): void
    {
        $mixin = new Mixin('Vendor\Project\HasName');
        $constraint->validate($mixin)->willReturn(new SomeViolation('Invalid mixin'));
        $this->add($constraint);

        $this->validate($mixin)->shouldThrow(InvalidModelException::class)->duringRaise();
    }

    function it_also_validates_constants(Constraint $constraint): void
    {
        $child = new Constant('MAX_LENGTH', '42');
        $constraint->validate($child)->willReturn(new SomeViolation('Invalid constant'));
        $this->constantValidator->add($constraint->getWrappedObject());

        $this->validate((new Mixin('Vendor\Project\HasName'))->addConstant($child))
            ->shouldThrow(InvalidModelException::class)->duringRaise();
    }

    function it_also_validates_properties(Constraint $constraint): void
    {
        $child = new Property('name');
        $constraint->validate($child)->willReturn(new SomeViolation('Invalid property'));
        $this->propertyValidator->add($constraint->getWrappedObject());

        $this->validate((new Mixin('Vendor\Project\HasName'))->addProperty($child))
            ->shouldThrow(InvalidModelException::class)->duringRaise();
    }

    function it_also_validates_methods(Constraint $constraint): void
    {
        $child = new Method('getName');
        $constraint->validate($child)->willReturn(new SomeViolation('Invalid method'));
        $this->methodValidator->add($constraint->getWrappedObject());

        $this->validate((new Mixin('Vendor\Project\HasName'))->addMethod($child))
            ->shouldThrow(InvalidModelException::class)->duringRaise();
    }
}
