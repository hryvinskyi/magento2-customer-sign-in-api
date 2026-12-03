<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api\Data;

/**
 * A sign-in whose first step proved the customer's identity and whose second step is still due
 *
 * No session is open for the customer while it waits. It lives for a limited time and allows a limited number of
 * entries, after which the sign-in starts over.
 *
 * @api
 */
interface PendingSignInInterface
{
    /**
     * Get the id of the customer whose sign-in waits
     *
     * @return int
     */
    public function getCustomerId(): int;

    /**
     * Get the id of the website the sign-in was started on
     *
     * @return int
     */
    public function getWebsiteId(): int;

    /**
     * Get the code of the method of the first step; `password` for the platform's own password check
     *
     * @return string
     */
    public function getFirstMethodCode(): string;

    /**
     * Get when the first step passed, in UTC
     *
     * @return \DateTimeImmutable
     */
    public function getStartedAt(): \DateTimeImmutable;

    /**
     * Get how many more second-step entries the pending sign-in allows
     *
     * @return int
     */
    public function getAttemptsLeft(): int;

    /**
     * Get how many second-step entries of the pending sign-in did not work
     *
     * @return int
     */
    public function getFailedAttempts(): int;

    /**
     * Get the factors that can answer the second step
     *
     * Switched-off methods included: a customer who has such a factor can still use it.
     *
     * @return list<FactorInterface> The customer's factors whose method has the Verification or the Recovery role
     */
    public function getVerificationFactors(): array;
}
