<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

/**
 * One way for a customer to prove who they are
 *
 * The extension point of the sign-in suite: a module contributes its method to the method pool as an item keyed by
 * the method's code, and the rest of the suite works with it through this contract alone.
 *
 * @api
 */
interface SignInMethodInterface
{
    /**
     * Get the method's code
     *
     * Lowercase letters and underscores, 2 to 32 characters. The code is stored with every factor of the method, so
     * it never changes once customers have enrolled. `password` names the platform's own password check and
     * `recovery` the recovery codes; no contributed method uses either.
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the method's name as the customer reads it, translated, such as "Authenticator app"
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get what the method can do in a sign-in
     *
     * @return list<SignInRole> At least one role, each once
     */
    public function getRoles(): array;

    /**
     * Whether the method is switched on for a website
     *
     * A switched-off method is not offered and refuses new sign-ins and enrolments there. A customer who already has
     * a factor of a switched-off method that answers a second step is still asked for it, and it still works.
     *
     * @param int $websiteId
     * @return bool
     */
    public function isEnabled(int $websiteId): bool;
}
