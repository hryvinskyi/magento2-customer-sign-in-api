<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

use Magento\Framework\Phrase;

/**
 * May refuse adding a factor to a customer for now
 *
 * The engine asks every admission before an enrolment writes anything, and a page that offers to add a factor asks the
 * same question to decide whether to offer it.
 *
 * @api
 */
interface EnrolmentAdmissionInterface
{
    /**
     * Why the customer may not add a factor now, worded for the customer, or null
     *
     * @param int $customerId
     * @return Phrase|null
     */
    public function refusal(int $customerId): ?Phrase;
}
