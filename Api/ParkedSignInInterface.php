<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

/**
 * Whether the current request turned a password sign-in into a pending sign-in
 *
 * A storefront page that signs customers in by password reads it to send the customer to the second step instead
 * of treating the sign-in as failed. A pending sign-in left by an earlier request does not count.
 *
 * @api
 */
interface ParkedSignInInterface
{
    /**
     * Whether a password sign-in in this request was parked as a pending sign-in
     *
     * @return bool
     */
    public function isParkedInThisRequest(): bool;
}
