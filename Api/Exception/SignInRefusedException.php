<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api\Exception;

use Magento\Framework\Exception\LocalizedException;

/**
 * A sign-in method change or a step of the sign-in was refused for a reason the customer can act on
 *
 * Its message is written for the customer and may be shown as it is. Any other exception, a localized one included,
 * carries a message written for a developer or an administrator and is not shown to a customer.
 *
 * @api
 */
class SignInRefusedException extends LocalizedException
{
}
