<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

/**
 * Claims a reserved second-step entry just before its check runs
 *
 * The gate asks every claim after the entry is reserved and before the method checks the answer. A claim may count
 * the entry, so that entries sent together are counted one after another; when it refuses, the entry is spent and
 * the check does not run.
 *
 * @api
 */
interface VerificationClaimInterface
{
    /**
     * Count this entry, or say why it may not be checked
     *
     * @param int $customerId
     * @param int $websiteId
     * @return RefusalReason|null null when the check may run
     */
    public function claim(int $customerId, int $websiteId): ?RefusalReason;
}
