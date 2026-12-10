<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

/**
 * Why a step of a customer's sign-in was refused
 *
 * The set is closed, so a page can word each refusal and decide where the visitor goes next. The values are stable
 * codes and never change.
 *
 * @api
 */
enum RefusalReason: string
{
    /**
     * The session holds no pending sign-in to finish
     */
    case NoPending = 'no_pending';

    /**
     * The pending sign-in outlived its lifetime; the sign-in starts over
     */
    case Expired = 'expired';

    /**
     * The factor belongs to another customer than the pending sign-in's
     */
    case NotYours = 'not_yours';

    /**
     * The method may not do what was asked of it
     *
     * A first step by a method that is unknown, switched off or cannot sign in alone, or a second step answered by a
     * factor whose method neither verifies nor recovers.
     */
    case MethodNotAllowed = 'method_not_allowed';

    /**
     * The check of the second step did not pass, and the pending sign-in still allows another entry
     */
    case WrongCode = 'wrong_code';

    /**
     * The pending sign-in has no entry left; it is discarded and the sign-in starts over
     */
    case AttemptsExhausted = 'attempts_exhausted';

    /**
     * The customer's budget of failed second-step entries is spent for now; the check was not run
     */
    case TooManyFailures = 'too_many_failures';

    /**
     * The sign-in belongs to another website than the one the request runs on: the pending sign-in was started there,
     * or, while accounts are kept per website, the account itself belongs to another website
     */
    case WrongWebsite = 'wrong_website';

    /**
     * Too many failed sign-ins came from the network the request came from; the account itself may be clean
     */
    case NetworkLimited = 'network_limited';
}
