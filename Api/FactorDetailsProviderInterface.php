<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

use Hryvinskyi\CustomerSignInApi\Api\Data\FactorInterface;

/**
 * Describes a factor of the method a package owns, for the people told about a change to it
 *
 * A passkey package can name the passkey provider, for example. A provider answers only for its own method's
 * factors. The engine merges the answers of every provider a store contributes, in the order they are contributed.
 *
 * @api
 */
interface FactorDetailsProviderInterface
{
    /**
     * Details of a factor, while its method's data still exists
     *
     * @param FactorInterface $factor
     * @return array<string, string> label => value, translated; empty for another method's factor
     */
    public function detailsOf(FactorInterface $factor): array;
}
