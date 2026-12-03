<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

/**
 * Whether a website requires a second sign-in step from a customer, and whether the customer still owes one
 *
 * The caller names the website it means: the website of the request for a storefront page, the customer's own
 * website for a customer access token. An id that no customer has is neither covered nor owing; neither method
 * throws for it.
 *
 * @api
 */
interface SecondStepRequirementInterface
{
    /**
     * Whether a website's requirement covers a customer
     *
     * True when the requirement is switched on for the website, the customer's group is one of the groups chosen
     * there, and at least one method with the Enforcement role is switched on for that website. Without such a
     * method nobody could meet the requirement, so it covers nobody. With no group chosen it covers nobody either.
     *
     * @param int $customerId
     * @param int $websiteId
     * @return bool
     */
    public function covers(int $customerId, int $websiteId): bool;

    /**
     * Whether a customer the website's requirement covers has not set up a second step yet
     *
     * True when the requirement covers the customer and the customer has no factor whose method has the Enforcement
     * role, whether that method is switched on or not.
     *
     * @param int $customerId
     * @param int $websiteId
     * @return bool
     */
    public function isOwedBy(int $customerId, int $websiteId): bool;
}
