<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Every sign-in method the installed modules contribute
 *
 * A contribution whose key differs from its method's code fails loudly rather than being left out. The platform's
 * own password check is not a member.
 *
 * @api
 */
interface SignInMethodPoolInterface
{
    /**
     * Get one method by its code
     *
     * @param string $code
     * @return SignInMethodInterface
     * @throws NoSuchEntityException When no installed module contributes a method of that code
     */
    public function get(string $code): SignInMethodInterface;

    /**
     * Get every method, whether switched on or not
     *
     * @return array<string, SignInMethodInterface> Keyed by method code
     */
    public function all(): array;
}
