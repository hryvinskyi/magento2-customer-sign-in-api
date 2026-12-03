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
 * A password was right, but the store requires a second sign-in step from the customer and they have not set one up
 *
 * Raised where a password alone would grant access without a session of the website, such as an access token for
 * the web API: a second step is set up only on the store's website. It is an authentication failure, so the web
 * APIs answer it as one. Its message is fixed, names no kind of method, and may be shown to the customer.
 *
 * @api
 */
class SecondStepSetUpRequiredException extends AuthenticationException
{
    /**
     * @param \Exception|null $cause
     * @param int $code
     */
    public function __construct(?\Exception $cause = null, int $code = 0)
    {
        parent::__construct(
            __("Your store requires a second sign-in step. Sign in on the store's website and add one."),
            $cause,
            $code
        );
    }
}
