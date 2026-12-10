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
 * Told about every change to a customer's factors, after the change is written
 *
 * The engine calls every listener a store contributes. A listener that throws is logged, and the change and the other
 * listeners go on: a listener can never undo or refuse a change.
 *
 * The change is written in a transaction of its own, which nests inside one the caller holds open. A listener then
 * runs after the change is written but before the caller commits, and a rollback of the caller's transaction leaves
 * the listener's work, an e-mail or an alert, about a change that did not happen.
 *
 * @api
 */
interface FactorChangeListenerInterface
{
    /**
     * A factor was added
     *
     * @param FactorInterface $factor
     * @param array $details What the method packages say about the factor, label => value, translated
     * @phpstan-param array<string, string> $details
     * @return void
     */
    public function added(FactorInterface $factor, array $details): void;

    /**
     * A factor was removed
     *
     * @param FactorInterface $factor The factor as it was before the removal
     * @param RemovalActor $actor
     * @param array $details What the method packages said about the factor before it was removed
     * @phpstan-param array<string, string> $details
     * @return void
     */
    public function removed(FactorInterface $factor, RemovalActor $actor, array $details): void;

    /**
     * A recovery code finished a sign-in
     *
     * @param int $customerId
     * @return void
     */
    public function recoveryCodeUsed(int $customerId): void;
}
