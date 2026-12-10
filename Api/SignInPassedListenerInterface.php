<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

/**
 * Told that a sign-in proved a second step and opened the customer's session
 *
 * A sign-in proves a second step in two ways: a second step answered at the verification gate passed, or a first
 * step was made by a method that also answers a second step (its roles include `SignInRole::Verification`), whose
 * own proof counts as both steps. A first step by a method that only signs in, such as a password or a code sent by
 * e-mail, opens the session without telling the listeners, even when the account needs no second step.
 *
 * A listener that throws is logged, and the sign-in stands.
 *
 * @api
 */
interface SignInPassedListenerInterface
{
    /**
     * A sign-in of the customer proved a second step, and the session is open
     *
     * @param int $customerId
     * @param int $websiteId
     * @return void
     */
    public function passed(int $customerId, int $websiteId): void;
}
