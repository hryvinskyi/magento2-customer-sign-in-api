<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

/**
 * How a step of a customer's sign-in ended
 *
 * The set is closed: a page or an endpoint that runs a step acts on exactly one of these.
 *
 * @api
 */
enum SignInOutcomeKind: string
{
    /**
     * The customer's session is open
     */
    case SignedIn = 'signed_in';

    /**
     * The first step proved the customer's identity, and a second step is due before the session opens
     *
     * A pending sign-in now waits for it; no session was opened.
     */
    case VerificationRequired = 'verification_required';

    /**
     * Nothing was opened; the outcome's refusal reason says why
     */
    case Refused = 'refused';
}
