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

namespace Memio\Validator\Violation;

use Memio\Validator\Violation;

class NoneViolation implements Violation
{
    public function getMessage(): string
    {
        return '';
    }
}
