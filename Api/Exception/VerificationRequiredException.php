<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api\Exception;

use Magento\Framework\Exception\AuthenticationException;

/**
 * A password was right, but the account needs a second sign-in step that only the store's website offers
 *
 * Raised where a password alone would grant access without a session of the website, such as an access token for
 * the web API. It is an authentication failure, so the web APIs answer it as one. Its message is fixed, says
 * nothing about the account's methods, and may be shown to the customer.
 *
 * @api
 */
class VerificationRequiredException extends AuthenticationException
{
    /**
     * @param \Exception|null $cause
     * @param int $code
     */
    public function __construct(?\Exception $cause = null, int $code = 0)
    {
        parent::__construct(
            __("This account needs a second sign-in step. Sign in on the store's website."),
            $cause,
            $code
        );
    }
}
