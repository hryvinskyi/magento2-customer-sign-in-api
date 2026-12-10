<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

use Hryvinskyi\CustomerSignInApi\Api\Data\PendingSignInInterface;
use Hryvinskyi\CustomerSignInApi\Api\Data\SignInOutcomeInterface;

/**
 * The first step of a customer's sign-in, and the pending sign-in it may leave in the current session
 *
 * @api
 */
interface SignInFlowInterface
{
    /**
     * Finish a first step that proved the customer's identity
     *
     * Opens the customer's session when no second step is due, or when the method of the first step can also answer
     * a second step. Otherwise parks a pending sign-in in the session, replacing an older one, and opens nothing.
     * A method that is unknown, switched off for the current website or cannot sign in alone is refused.
     *
     * @param int $customerId
     * @param string $methodCode The method that proved the customer's identity
     * @return SignInOutcomeInterface SignedIn, VerificationRequired, or Refused with MethodNotAllowed (the method
     *     may not sign in here) or WrongWebsite (accounts are kept per website and this account belongs to another)
     */
    public function completeFirstStep(int $customerId, string $methodCode): SignInOutcomeInterface;

    /**
     * Get the pending sign-in of the current session
     *
     * @return PendingSignInInterface|null Null when there is none, or it expired or was used up
     */
    public function pending(): ?PendingSignInInterface;

    /**
     * Why the current session has no pending sign-in that can still be answered
     *
     * A page that finds no pending sign-in reads it to tell the customer why their sign-in ended.
     *
     * @return RefusalReason|null Expired when the pending sign-in took longer than its time limit,
     *     AttemptsExhausted when its entries were used up, null when one can still be answered or there is none
     *     (never started, finished or cancelled)
     */
    public function pendingEndedBy(): ?RefusalReason;

    /**
     * Discard the pending sign-in of the current session, if any
     *
     * @return void
     */
    public function cancelPending(): void;
}
