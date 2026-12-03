<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api\Data;

use Hryvinskyi\CustomerSignInApi\Api\RefusalReason;
use Hryvinskyi\CustomerSignInApi\Api\SignInOutcomeKind;

/**
 * How a step of a customer's sign-in ended: what the page or endpoint that ran it acts on
 *
 * @api
 */
interface SignInOutcomeInterface
{
    /**
     * Get how the step ended
     *
     * @return SignInOutcomeKind
     */
    public function getKind(): SignInOutcomeKind;

    /**
     * Get why the step was refused
     *
     * @return RefusalReason|null Set exactly when the kind is Refused
     */
    public function getRefusalReason(): ?RefusalReason;

    /**
     * Get how many more second-step entries the pending sign-in allows after this step
     *
     * @return int|null Null when the outcome leaves no pending sign-in that goes on
     */
    public function getAttemptsLeft(): ?int;
}
