<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api\Data;

/**
 * What a successful enrolment created
 *
 * @api
 */
interface EnrolmentResultInterface
{
    /**
     * Get the factor the enrolment created
     *
     * @return FactorInterface
     */
    public function getFactor(): FactorInterface;

    /**
     * Get the recovery codes created with this enrolment
     *
     * They exist in clear only here: the store keeps no readable copy, so they are shown to the customer once.
     *
     * @return list<string>|null Null when the enrolment created none
     */
    public function getRecoveryCodes(): ?array;
}
