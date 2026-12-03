<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

use Hryvinskyi\CustomerSignInApi\Api\Data\FactorInterface;

/**
 * Stores a method's own data for a factor being enrolled
 *
 * A method module hands one to the enrolment. It runs inside the enrolment's transaction, after the factor got its
 * id: anything it throws rolls the whole enrolment back, the factor included.
 *
 * @api
 */
interface FactorDataWriterInterface
{
    /**
     * Store the method's data for the new factor
     *
     * @param FactorInterface $factor
     * @return void
     */
    public function write(FactorInterface $factor): void;
}
