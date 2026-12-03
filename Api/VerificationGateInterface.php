<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

use Hryvinskyi\CustomerSignInApi\Api\Data\SignInOutcomeInterface;

/**
 * The only way to finish the second step of a pending sign-in
 *
 * @api
 */
interface VerificationGateInterface
{
    /**
     * Answer the second step of the current session's pending sign-in with one of the customer's factors
     *
     * Runs $check only when the pending sign-in, the factor and the customer's budget of failed entries allow it, and
     * only after one entry of the pending sign-in was reserved: parallel requests cannot use more entries than it
     * allows. When the check passes, the customer's session opens and the factor is marked used; when it does not,
     * the failure is counted.
     *
     * A check that throws is a failure: it is counted and logged, never rethrown to the caller. A check catches its
     * own expected refusals (a ceremony that does not verify, a code that does not match) and answers false.
     *
     * @param int $factorId
     * @param \Closure $check The method's own proof, such as comparing a typed code; answers whether it passed
     * @phpstan-param \Closure(): bool $check
     * @return SignInOutcomeInterface SignedIn, or Refused with the reason
     */
    public function verify(int $factorId, \Closure $check): SignInOutcomeInterface;
}
