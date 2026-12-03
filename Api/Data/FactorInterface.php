<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api\Data;

/**
 * One sign-in method enrolled by one customer: a passkey, an authenticator app, a phone number, the recovery codes
 *
 * A read model. A factor is created only by an enrolment and changed only by being used or removed. The recovery
 * codes are one factor of the method `recovery`, so a customer's second-step options are one list.
 *
 * @api
 */
interface FactorInterface
{
    /**
     * Get the factor's id
     *
     * @return int
     */
    public function getFactorId(): int;

    /**
     * Get the id of the customer the factor belongs to
     *
     * @return int
     */
    public function getCustomerId(): int;

    /**
     * Get the code of the factor's sign-in method
     *
     * @return string
     */
    public function getMethodCode(): string;

    /**
     * Get the name the customer gave the factor, or the one it was given for them
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get when the factor was enrolled, in UTC
     *
     * @return \DateTimeImmutable
     */
    public function getCreatedAt(): \DateTimeImmutable;

    /**
     * Get when the factor last finished a sign-in, in UTC
     *
     * @return \DateTimeImmutable|null Null when it never has
     */
    public function getLastUsedAt(): ?\DateTimeImmutable;
}
