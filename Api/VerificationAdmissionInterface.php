<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

/**
 * May refuse a second-step entry before anything is spent on it
 *
 * The gate asks every admission after it has made sure the factor may answer the pending sign-in, and before it
 * reserves an entry: a refusal here leaves the pending sign-in and the customer's budget of failures as they were.
 * An admission only reads; it never counts.
 *
 * @api
 */
interface VerificationAdmissionInterface
{
    /**
     * Why this entry is refused, or null to let it through
     *
     * @param int $customerId
     * @param int $websiteId
     * @return RefusalReason|null
     */
    public function refusal(int $customerId, int $websiteId): ?RefusalReason;
}
