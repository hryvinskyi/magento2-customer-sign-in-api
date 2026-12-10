<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\CustomerSignInApi\Api;

use Hryvinskyi\CustomerSignInApi\Api\Data\EnrolmentResultInterface;
use Hryvinskyi\CustomerSignInApi\Api\Exception\SignInRefusedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Adds and removes a customer's factors
 *
 * Every factor added and every factor removed is told to the store's factor-change listeners
 * (FactorChangeListenerInterface) after the change is written; the engine's own listener e-mails the customer,
 * except about a removal a data-erasure run makes (RemovalActor::Erasure). The recovery codes come and go with the
 * factors that make a second step due: the first such factor creates them, and removing the last one removes them.
 *
 * @api
 */
interface FactorEnrolmentInterface
{
    /**
     * Enrol a new factor for a customer
     *
     * One transaction: the factor, the method's own data written by $writer and, for the customer's first factor
     * that makes a second step due, the recovery codes. Anything that fails rolls all of it back.
     *
     * @param int $customerId
     * @param string $methodCode
     * @param string $label The factor's name; surrounding spaces are dropped
     * @param FactorDataWriterInterface $writer
     * @return EnrolmentResultInterface
     * @throws SignInRefusedException When an enrolment admission refuses the customer (nothing is written), when the
     *                                method is unknown, can neither sign in nor verify, or is switched off for the
     *                                current website, or when the label is empty or too long
     */
    public function enrol(
        int $customerId,
        string $methodCode,
        string $label,
        FactorDataWriterInterface $writer
    ): EnrolmentResultInterface;

    /**
     * Remove one factor of a customer
     *
     * The recovery codes cannot be removed on their own: they go with the last factor that makes a second step due.
     * While the second-step requirement of the current website covers the customer, the customer may not remove
     * their last factor that makes a second step due; a store administrator and a data-erasure run may.
     *
     * @param int $customerId
     * @param int $factorId
     * @param RemovalActor $actor
     * @return void
     * @throws NoSuchEntityException When the customer has no factor of that id
     * @throws SignInRefusedException When the factor is the recovery codes, or when the customer removes their last
     *                                factor that makes a second step due while the requirement covers them
     */
    public function remove(int $customerId, int $factorId, RemovalActor $actor): void;

    /**
     * Remove every factor of a customer, the recovery codes included
     *
     * @param int $customerId
     * @param RemovalActor $actor
     * @return void
     */
    public function removeAll(int $customerId, RemovalActor $actor): void;

    /**
     * Record that a factor just finished a sign-in
     *
     * @param int $factorId
     * @return void
     */
    public function markUsed(int $factorId): void;
}
