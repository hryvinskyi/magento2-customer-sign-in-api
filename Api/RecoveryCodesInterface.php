<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

use Hryvinskyi\CustomerSignInApi\Api\Exception\SignInRefusedException;

/**
 * A customer's recovery codes: single-use backup answers to a second step
 *
 * The store keeps no readable copy of a code; it can only tell whether a code a customer types is one of theirs.
 *
 * @api
 */
interface RecoveryCodesInterface
{
    /**
     * Replace the customer's recovery codes with a new set
     *
     * Every earlier code stops working.
     *
     * @param int $customerId
     * @return list<string> The new codes, shown to the customer once
     * @throws SignInRefusedException When the customer has no factor that makes a second step due
     */
    public function regenerate(int $customerId): array;

    /**
     * Count the customer's recovery codes that are still unused
     *
     * @param int $customerId
     * @return int
     */
    public function remaining(int $customerId): int;

    /**
     * Use one of the customer's recovery codes
     *
     * The code is compared without regard to letter case, separators and spaces. The customer is e-mailed when a
     * code is used.
     *
     * @param int $customerId
     * @param string $code
     * @return bool True once per code; false for a code that is not the customer's or was used before
     */
    public function consume(int $customerId, string $code): bool;
}
