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

use Memio\Model\Contract;
use Memio\Model\Enum;
use Memio\Model\File;
use Memio\Model\Mixin;
use Memio\Model\Objekt;
use Memio\Validator\ModelValidator;
use Memio\Validator\ModelValidator\ContractValidator;
use Memio\Validator\ModelValidator\EnumValidator;
use Memio\Validator\ModelValidator\MixinValidator;
use Memio\Validator\ModelValidator\ObjectValidator;
use Memio\Validator\ViolationCollection;
use PhpSpec\ObjectBehavior;

class FileValidatorSpec extends ObjectBehavior
{
    function let(
        ContractValidator $contractValidator,
        ObjectValidator $objectValidator,
    ): void {
        $this->beConstructedWith($contractValidator, $objectValidator);
    }

    function it_is_a_model_validator(): void
    {
        $this->shouldImplement(ModelValidator::class);
    }

    function it_supports_contracts(File $model): void
    {
        $this->supports($model)->shouldBe(true);
    }

    function it_also_validates_contract(
        Contract $contract,
        ContractValidator $contractValidator,
        File $model,
    ): void {
        $violationCollection = new ViolationCollection();

        $contractValidator->validate($contract)->willReturn(
            $violationCollection,
        );

        $this->validate($model);
    }

    function it_also_validates_objekt(
        Objekt $objekt,
        ObjectValidator $objectValidator,
        File $model,
    ): void {
        $violationCollection = new ViolationCollection();

        $objectValidator->validate($objekt)->willReturn($violationCollection);

        $this->validate($model);
    }

    function it_also_validates_enum(
        ContractValidator $contractValidator,
        EnumValidator $enumValidator,
        ObjectValidator $objectValidator,
    ): void {
        $enum = new Enum('Vendor\Project\MyEnum');
        $file = (new File('src/Vendor/Project/MyEnum.php'))->setStructure($enum);
        $this->beConstructedWith($contractValidator, $objectValidator, $enumValidator);

        $enumValidator->validate($enum)->shouldBeCalled()->willReturn(new ViolationCollection());

        $this->validate($file);
    }

    function it_also_validates_mixin(
        ContractValidator $contractValidator,
        MixinValidator $mixinValidator,
        ObjectValidator $objectValidator,
    ): void {
        $mixin = new Mixin('Vendor\Project\HasName');
        $file = (new File('src/Vendor/Project/HasName.php'))->setStructure($mixin);
        $this->beConstructedWith($contractValidator, $objectValidator, null, $mixinValidator);

        $mixinValidator->validate($mixin)->shouldBeCalled()->willReturn(new ViolationCollection());

        $this->validate($file);
    }
}
