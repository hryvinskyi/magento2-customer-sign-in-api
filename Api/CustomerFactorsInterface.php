<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

use Hryvinskyi\CustomerSignInApi\Api\Data\FactorInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * The factors a customer has enrolled, and whether their sign-ins need a second step
 *
 * @api
 */
interface CustomerFactorsInterface
{
    /**
     * Get every factor of a customer, the recovery codes included
     *
     * @param int $customerId
     * @return list<FactorInterface> Ordered by creation
     */
    public function listFor(int $customerId): array;

    /**
     * Get one factor of a customer
     *
     * Scoped to the customer: the id of another customer's factor is answered as no such factor.
     *
     * @param int $customerId
     * @param int $factorId
     * @return FactorInterface
     * @throws NoSuchEntityException When the customer has no factor of that id
     */
    public function get(int $customerId, int $factorId): FactorInterface;

    /**
     * Whether the customer's sign-ins need a second step
     *
     * True when the customer has a factor whose method has the Enforcement role, whether that method is switched on
     * or not.
     *
     * @param int $customerId
     * @return bool
     */
    public function requiresVerification(int $customerId): bool;
}
