<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

/**
 * What a sign-in method can do in a customer's sign-in
 *
 * The set is closed: every sign-in is decided from these four roles alone, and a method states the roles it has.
 * A method may have several. The values are stable codes and never change.
 *
 * @api
 */
enum SignInRole: string
{
    /**
     * The method proves who the customer is on its own, as the first step of a sign-in
     */
    case SignIn = 'sign_in';

    /**
     * The method answers a second step that is due
     *
     * Having a factor of such a method does not by itself make the second step due.
     */
    case Verification = 'verification';

    /**
     * A factor of the method makes the second step due for every later sign-in of its customer
     */
    case Enforcement = 'enforcement';

    /**
     * The method is a backup answer to a second step that is due, and never makes it due
     */
    case Recovery = 'recovery';
}
