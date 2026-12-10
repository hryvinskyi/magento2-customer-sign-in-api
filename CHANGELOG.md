# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.0] - 2026-12-10

### Added
- `FactorChangeListenerInterface`: told about every factor added or removed, with the factor's details, and every
  recovery code used, after the change is written. Inside a transaction the caller holds open, that is before the
  caller commits.
- `FactorDetailsProviderInterface`: a method package describes its own factors, read before a removal deletes them.
- `VerificationAdmissionInterface` and `VerificationClaimInterface`: a store's own rules may refuse a second-step entry
  before anything is spent, or count a reserved entry before its check runs.
- `SignInPassedListenerInterface`: told when a sign-in proved a second step: a second step answered at the
  verification gate, or a first step by a method that also verifies. A first step by a method that only signs in is
  not told.
- `SignInFlowInterface::pendingEndedBy()`: why the session's pending sign-in can no longer be answered (`Expired`,
  `AttemptsExhausted`), so a page tells the customer why their sign-in ended.
- `RefusalReason::NetworkLimited`: too many failed sign-ins came from the request's network; the account itself may
  be clean.
- `SecondStepFailedListenerInterface`: told when a second-step check did not pass.
- `EnrolmentAdmissionInterface`: may refuse adding a factor for now; `FactorEnrolmentInterface::enrol()` asks it first.

## [1.0.1] - 2026-12-09

### Added
- Composer suggests `hryvinskyi/magento2-customer-sign-in`.

## [1.0.0] - 2026-12-02

### Added
- Sign-in methods as an extension point: a method's code, label, roles and per-website switch, and the pool every
  installed method is contributed to.
- The closed set of roles a method can have: signing in alone, answering a second step that is due, making the second
  step due, and recovering a second step without making it due.
- A customer's factors as a read model, the enrolment that adds them with the method's own data in one transaction,
  their removal by the customer or by an administrator, and whether a customer's sign-ins need a second step.
- A third removal actor, `RemovalActor::Erasure`, for a data-erasure or anonymisation run: the customer is not told
  about such a removal, because the run answers to the person for it.
- Recovery codes: one set per customer, created with the first factor that makes a second step due, regenerated,
  counted and used once each.
- The sign-in flow after a first step, the pending sign-in it may leave (with its entries left and the entries that did
  not work), and the verification gate that is the only way to finish a second step.
- The closed sets of outcomes and refusal reasons a sign-in step ends in.
- Whether the signed-in customer proved who they are recently, and whether the current request parked a password
  sign-in.
- The refusal of a password-only access for an account that needs a second sign-in step.
- The store's second-step requirement (`SecondStepRequirementInterface`): whether a website's requirement covers a
  customer (switched on there, the customer's group chosen there, and a method that makes a second step due switched
  on there), and whether a covered customer still owes a second step. The caller names the website; a customer id
  that no customer has is neither covered nor owing.
- The refusal of a password-only access for a customer who owes the second step the store requires
  (`SecondStepSetUpRequiredException`, an `AuthenticationException` with a fixed message the customer may read).
- `FactorEnrolmentInterface::remove()` refuses a customer the requirement covers who removes their last factor that
  makes a second step due; a store administrator and a data-erasure run may remove it.
