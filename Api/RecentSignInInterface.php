<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

/**
 * Whether the signed-in customer proved who they are recently enough to change their sign-in methods
 *
 * @api
 */
interface RecentSignInInterface
{
    /**
     * Whether the current session was opened recently by a sign-in that proved identity
     *
     * Only a password sign-in or a sign-in of this suite counts, and only for the customer signed in now, within the
     * configured window. A session opened without such a proof, such as a store administrator signed in as the
     * customer or a switch of store view, is never recent.
     *
     * @return bool
     */
    public function isRecent(): bool;
}
