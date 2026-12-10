<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

/**
 * Told that the check of a second-step entry did not pass, the entry that used up the pending sign-in included
 *
 * A listener that throws is logged, and the refusal stands.
 *
 * @api
 */
interface SecondStepFailedListenerInterface
{
    /**
     * A second-step entry did not pass its check
     *
     * @param int $customerId
     * @param int $websiteId
     * @return void
     */
    public function failed(int $customerId, int $websiteId): void;
}
