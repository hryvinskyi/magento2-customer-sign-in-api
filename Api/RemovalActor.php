<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

/**
 * Who removed a customer's factor
 *
 * The set is closed. The customer is told about a removal they or a store administrator made, and the notice says
 * which of them did it; a removal a data-erasure run makes is not told.
 *
 * @api
 */
enum RemovalActor: string
{
    /**
     * The customer removed it from their own account
     */
    case Customer = 'customer';

    /**
     * A store administrator removed it
     */
    case Admin = 'admin';

    /**
     * A data-erasure or anonymisation run removed it
     *
     * The customer is not told: the run that erases or anonymises the account answers to the person for it.
     */
    case Erasure = 'erasure';
}
