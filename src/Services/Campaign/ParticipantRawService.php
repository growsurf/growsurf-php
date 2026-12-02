<?php

declare(strict_types=1);

namespace Growsurf\Services\Campaign;

use Growsurf\Campaign\Language;
use Growsurf\Campaign\Participant\Participant;
use Growsurf\Campaign\Participant\ParticipantAddParams;
use Growsurf\Campaign\Participant\ParticipantBulkDeleteParams;
use Growsurf\Campaign\Participant\ParticipantBulkDeleteResponse;
use Growsurf\Campaign\Participant\ParticipantBulkMoveParams;
use Growsurf\Campaign\Participant\ParticipantBulkMoveResponse;
use Growsurf\Campaign\Participant\ParticipantCancelDelayedReferralParams;
use Growsurf\Campaign\Participant\ParticipantDeleteParams;
use Growsurf\Campaign\Participant\ParticipantDeleteResponse;
use Growsurf\Campaign\Participant\ParticipantEmailParams;
use Growsurf\Campaign\Participant\ParticipantEmailResponse;
use Growsurf\Campaign\Participant\ParticipantGetAnalyticsResponse;
use Growsurf\Campaign\Participant\ParticipantGetPayoutDestinationParams;
use Growsurf\Campaign\Participant\ParticipantGetPayoutDestinationResponse;
use Growsurf\Campaign\Participant\ParticipantListActivityLogsParams;
use Growsurf\Campaign\Participant\ParticipantListActivityLogsResponse;
use Growsurf\Campaign\Participant\ParticipantListCommissionsParams;
use Growsurf\Campaign\Participant\ParticipantListCommissionsParams\Status;
use Growsurf\Campaign\Participant\ParticipantListPayoutsParams;
use Growsurf\Campaign\Participant\ParticipantListReferralsParams;
use Growsurf\Campaign\Participant\ParticipantListReferralsParams\SortBy;
use Growsurf\Campaign\Participant\ParticipantListRewardsParams;
use Growsurf\Campaign\Participant\ParticipantListRewardsResponse;
use Growsurf\Campaign\Participant\ParticipantRecordTransactionParams;
use Growsurf\Campaign\Participant\ParticipantRecordTransactionResponse;
use Growsurf\Campaign\Participant\ParticipantRecordTransactionResponse\UnionMember0;
use Growsurf\Campaign\Participant\ParticipantRecordTransactionResponse\UnionMember1;
use Growsurf\Campaign\Participant\ParticipantRefundTransactionParams;
use Growsurf\Campaign\Participant\ParticipantRefundTransactionResponse;
use Growsurf\Campaign\Participant\ParticipantRequestPayoutDestinationConfirmationParams;
use Growsurf\Campaign\Participant\ParticipantRequestPayoutDestinationConfirmationResponse;
use Growsurf\Campaign\Participant\ParticipantRetrieveAnalyticsParams;
use Growsurf\Campaign\Participant\ParticipantRetrieveAnalyticsParams\Interval;
use Growsurf\Campaign\Participant\ParticipantRetrieveParams;
use Growsurf\Campaign\Participant\ParticipantSendInvitesParams;
use Growsurf\Campaign\Participant\ParticipantSendInvitesResponse;
use Growsurf\Campaign\Participant\ParticipantTriggerReferralParams;
use Growsurf\Campaign\Participant\ParticipantTriggerReferralResponse;
use Growsurf\Campaign\Participant\ParticipantUpdateParams;
use Growsurf\Campaign\Participant\ParticipantUpdateParams\AffiliateStatus;
use Growsurf\Campaign\Participant\ParticipantUpdateParams\ReferralStatus;
use Growsurf\Campaign\ParticipantCommissionList;
use Growsurf\Campaign\ParticipantPayoutList;
use Growsurf\Campaign\ReferralList;
use Growsurf\Client;
use Growsurf\Core\Contracts\BaseResponse;
use Growsurf\Core\Exceptions\APIException;
use Growsurf\Core\Util;
use Growsurf\RequestOptions;
use Growsurf\ServiceContracts\Campaign\ParticipantRawContract;

/**
 * @phpstan-import-type RequestOpts from \Growsurf\RequestOptions
 */
final class ParticipantRawService implements ParticipantRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Retrieves a single participant by GrowSurf participant ID or email address.
     *
     * @param string $participantIDOrEmail growSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{id: string}|ParticipantRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Participant>
     *
     * @throws APIException
     */
    public function retrieve(
        string $participantIDOrEmail,
        array|ParticipantRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['campaign/%1$s/participant/%2$s', $id, $participantIDOrEmail],
            options: $options,
            convert: Participant::class,
        );
    }

    /**
     * @api
     *
     * Updates a participant by GrowSurf participant ID or email address. For affiliate programs, set `affiliateStatus` to `APPROVED`, `SUSPENDED`, or `BANNED`. `APPROVED` enrolls the participant as an affiliate. `SUSPENDED` and `BANNED` require an existing affiliate. This endpoint does not accept `isAffiliate`, and affiliate enrollment cannot be removed through REST.
     *
     * @param string $participantIDOrEmail path param: GrowSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string,
     *   affiliateStatus?: AffiliateStatus|value-of<AffiliateStatus>,
     *   email?: string,
     *   firstName?: string,
     *   language?: Language|value-of<Language>|null,
     *   lastName?: string,
     *   metadata?: array<string,mixed>,
     *   notes?: string,
     *   referralStatus?: ReferralStatus|value-of<ReferralStatus>,
     *   referredBy?: string,
     *   unsubscribed?: bool,
     *   vanityKeys?: list<string>,
     * }|ParticipantUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Participant>
     *
     * @throws APIException
     */
    public function update(
        string $participantIDOrEmail,
        array|ParticipantUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['campaign/%1$s/participant/%2$s', $id, $participantIDOrEmail],
            body: (object) array_diff_key($parsed, array_flip(['id'])),
            options: $options,
            convert: Participant::class,
        );
    }

    /**
     * @api
     *
     * Removes participant access immediately by GrowSurf participant ID or email address. Related record cleanup completes automatically. Do not repeat a successful deletion to finish cleanup. A `202` response includes pending analytics erasure details.
     *
     * @param string $participantIDOrEmail growSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{id: string}|ParticipantDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantDeleteResponse>
     *
     * @throws APIException
     */
    public function delete(
        string $participantIDOrEmail,
        array|ParticipantDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['campaign/%1$s/participant/%2$s', $id, $participantIDOrEmail],
            options: $options,
            convert: ParticipantDeleteResponse::class,
        );
    }

    /**
     * @api
     *
     * Deletes a list of participants from a program in one request. Each entry in `participants` is a GrowSurf participant ID or an email address (mixed lists are allowed). Up to `200` entries per request — chunk larger lists across multiple calls. The response reports a per-row `status` for every submitted entry, so a `200` can include rows that were `NOT_FOUND` or failed. Deletion is permanent. Successful rows lose participant access immediately; related record cleanup completes automatically, subject to required financial record retention. A `202` response also includes `analyticsErasure` when analytics erasure is pending.
     *
     * @param string $id growSurf program ID
     * @param array{participants: list<string>}|ParticipantBulkDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantBulkDeleteResponse>
     *
     * @throws APIException
     */
    public function bulkDelete(
        string $id,
        array|ParticipantBulkDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantBulkDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['campaign/%1$s/participants/bulk-delete', $id],
            body: (object) $parsed,
            options: $options,
            convert: ParticipantBulkDeleteResponse::class,
        );
    }

    /**
     * @api
     *
     * Moves a list of participants to a group, or to Default with `groupId: null`. Each entry in `participants` is a GrowSurf participant ID or an email address (mixed lists are allowed). Up to `200` entries per request. The response reports a per-row `status` for every submitted entry, so a `200` can include rows that were `NOT_FOUND`. All found participants move together: if the move fails, no one moves. A move is a manual placement, so the group's email and domain rules do not override it later, and it removes the participant from any other group's `PARTICIPANT` rules. A move applies to new referrals only. Rewards already earned keep their amounts. An ID that is not a group in this program returns `400`.
     *
     * @param string $id growSurf program ID
     * @param array{participants: list<string>, groupID: string|null}|ParticipantBulkMoveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantBulkMoveResponse>
     *
     * @throws APIException
     */
    public function bulkMove(
        string $id,
        array|ParticipantBulkMoveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantBulkMoveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['campaign/%1$s/participants/bulk-move', $id],
            body: (object) $parsed,
            options: $options,
            convert: ParticipantBulkMoveResponse::class,
        );
    }

    /**
     * @api
     *
     * Adds a new participant to the program. If the email already exists, the existing participant is returned unchanged. One exception: if that participant claimed an offer in the Claim Offer Popup and the signup is not complete yet, this call completes the signup with the original referrer and saves any non-blank `firstName`, `lastName`, and `metadata` you send. For affiliate programs, set `isAffiliate` to `true` to enroll a new participant as an approved affiliate or `false` to create a non-affiliate. If you omit `isAffiliate`, a valid `referredBy` creates a referred non-affiliate; without a valid referrer, the new participant is enrolled as an approved affiliate. You can send a valid `referredBy` with `isAffiliate: true` to keep the referral attribution and enroll the participant as an affiliate. A new participant with a valid `referredBy` counts as a referred signup. When the program's `referralTrigger` is `CUSTOM`, that signup can earn Lead-event rewards and commissions for the referrer, the same as a signup through the public client or mobile flow.
     *
     * @param string $id growSurf program ID
     * @param array{
     *   email: string,
     *   fingerprint?: string,
     *   firstName?: string,
     *   ipAddress?: string,
     *   isAffiliate?: bool,
     *   language?: Language|value-of<Language>,
     *   lastName?: string,
     *   metadata?: array<string,mixed>,
     *   mobileInstanceID?: string,
     *   referralStatus?: ParticipantAddParams\ReferralStatus|value-of<ParticipantAddParams\ReferralStatus>,
     *   referredAt?: int|null,
     *   referredBy?: string,
     *   usState?: string|null,
     * }|ParticipantAddParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Participant>
     *
     * @throws APIException
     */
    public function add(
        string $id,
        array|ParticipantAddParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantAddParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['campaign/%1$s/participant', $id],
            body: (object) $parsed,
            options: $options,
            convert: Participant::class,
        );
    }

    /**
     * @api
     *
     * **Affiliate programs only.** Retrieves a paged list of commissions earned by a participant.
     *
     * @param string $participantIDOrEmail path param: GrowSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string, limit?: int, nextID?: string, status?: Status|value-of<Status>
     * }|ParticipantListCommissionsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantCommissionList>
     *
     * @throws APIException
     */
    public function listCommissions(
        string $participantIDOrEmail,
        array|ParticipantListCommissionsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantListCommissionsParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'campaign/%1$s/participant/%2$s/commissions', $id, $participantIDOrEmail,
            ],
            query: Util::array_transform_keys($parsed, ['nextID' => 'nextId']),
            options: $options,
            convert: ParticipantCommissionList::class,
        );
    }

    /**
     * @api
     *
     * **Affiliate programs only.** Retrieves a paged list of payouts that belong to a participant.
     *
     * @param string $participantIDOrEmail path param: GrowSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string,
     *   limit?: int,
     *   nextID?: string,
     *   status?: ParticipantListPayoutsParams\Status|value-of<ParticipantListPayoutsParams\Status>,
     * }|ParticipantListPayoutsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantPayoutList>
     *
     * @throws APIException
     */
    public function listPayouts(
        string $participantIDOrEmail,
        array|ParticipantListPayoutsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantListPayoutsParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'campaign/%1$s/participant/%2$s/payouts', $id, $participantIDOrEmail,
            ],
            query: Util::array_transform_keys($parsed, ['nextID' => 'nextId']),
            options: $options,
            convert: ParticipantPayoutList::class,
        );
    }

    /**
     * @api
     *
     * Retrieves referrals and email invites made by a participant.
     *
     * @param string $participantIDOrEmail path param: GrowSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string,
     *   desc?: bool,
     *   email?: string,
     *   firstName?: string,
     *   lastName?: string,
     *   limit?: int,
     *   nextID?: string,
     *   offset?: int,
     *   referralStatus?: \Growsurf\Campaign\Participant\ReferralStatus|value-of<\Growsurf\Campaign\Participant\ReferralStatus>,
     *   sortBy?: value-of<SortBy>,
     * }|ParticipantListReferralsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ReferralList>
     *
     * @throws APIException
     */
    public function listReferrals(
        string $participantIDOrEmail,
        array|ParticipantListReferralsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantListReferralsParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'campaign/%1$s/participant/%2$s/referrals', $id, $participantIDOrEmail,
            ],
            query: Util::array_transform_keys($parsed, ['nextID' => 'nextId']),
            options: $options,
            convert: ReferralList::class,
        );
    }

    /**
     * @api
     *
     * Retrieves a paged list of rewards earned by a participant.
     *
     * @param string $participantIDOrEmail path param: GrowSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string, limit?: int, nextID?: string
     * }|ParticipantListRewardsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantListRewardsResponse>
     *
     * @throws APIException
     */
    public function listRewards(
        string $participantIDOrEmail,
        array|ParticipantListRewardsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantListRewardsParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'campaign/%1$s/participant/%2$s/rewards', $id, $participantIDOrEmail,
            ],
            query: Util::array_transform_keys($parsed, ['nextID' => 'nextId']),
            options: $options,
            convert: ParticipantListRewardsResponse::class,
        );
    }

    /**
     * @api
     *
     * **Affiliate programs only.** Records a sale made by a referred customer and generates affiliate commissions for their referrer when applicable. Requires at least one transaction identifier (externalId, transactionId, orderId, paymentId, invoiceId, paymentIntentId, or chargeId) so repeated requests can be de-duplicated — without one, a resent sale would create a second commission. Reuse the same identifier(s) when refunding.
     *
     * @param string $participantIDOrEmail path param: GrowSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string,
     *   currency: string,
     *   grossAmount: int,
     *   amountCashNet?: int,
     *   amountPaid?: int,
     *   chargeID?: string,
     *   customerID?: string,
     *   description?: string,
     *   externalID?: string,
     *   invoiceID?: string,
     *   invoiceSubtotalExcludingTax?: int,
     *   invoiceTotal?: int,
     *   invoiceTotalExcludingTax?: int,
     *   netAmount?: int,
     *   orderID?: string,
     *   paidAt?: int,
     *   paymentID?: string,
     *   paymentIntentID?: string,
     *   subscriptionID?: string,
     *   taxAmount?: int,
     *   totalTaxAmount?: int,
     *   totalTaxAmounts?: list<array<string,mixed>>,
     *   totalTaxes?: list<array<string,mixed>>,
     *   transactionID?: string,
     *   paymentProvider?: ParticipantRecordTransactionParams\PaymentProvider|value-of<ParticipantRecordTransactionParams\PaymentProvider>,
     *   testMode?: bool,
     * }|ParticipantRecordTransactionParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<UnionMember0|UnionMember1>
     *
     * @throws APIException
     */
    public function recordTransaction(
        string $participantIDOrEmail,
        array|ParticipantRecordTransactionParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantRecordTransactionParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'campaign/%1$s/participant/%2$s/transaction', $id, $participantIDOrEmail,
            ],
            body: (object) array_diff_key($parsed, array_flip(['id'])),
            options: $options,
            convert: ParticipantRecordTransactionResponse::class,
        );
    }

    /**
     * @api
     *
     * **Affiliate programs only.** Records an amendment (refund, partial refund, refund cancellation, or chargeback) against a previously recorded transaction and reverses or adjusts the referrer's commission. The inverse of Record Affiliate Transaction. Identify the original transaction with the same identifier(s) you sent when recording it. Commissions already paid out to the affiliate are not clawed back. The amendment still updates the sale revenue used in program reporting; full refunds and chargebacks also update tax reporting.
     *
     * @param string $participantIDOrEmail path param: GrowSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string,
     *   amendmentType?: ParticipantRefundTransactionParams\AmendmentType|value-of<ParticipantRefundTransactionParams\AmendmentType>,
     *   amount?: int,
     *   amountRefunded?: int,
     *   chargeID?: string,
     *   currency?: string,
     *   description?: string,
     *   externalID?: string,
     *   invoiceID?: string,
     *   orderID?: string,
     *   paymentID?: string,
     *   paymentIntentID?: string,
     *   refundAmount?: int,
     *   refundID?: string,
     *   refundStatus?: string,
     *   transactionID?: string,
     *   paymentProvider?: ParticipantRefundTransactionParams\PaymentProvider|value-of<ParticipantRefundTransactionParams\PaymentProvider>,
     *   testMode?: bool,
     * }|ParticipantRefundTransactionParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantRefundTransactionResponse>
     *
     * @throws APIException
     */
    public function refundTransaction(
        string $participantIDOrEmail,
        array|ParticipantRefundTransactionParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantRefundTransactionParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'campaign/%1$s/participant/%2$s/transaction/refund',
                $id,
                $participantIDOrEmail,
            ],
            body: (object) array_diff_key($parsed, array_flip(['id'])),
            options: $options,
            convert: ParticipantRefundTransactionResponse::class,
        );
    }

    /**
     * @api
     *
     * Sends email invites on behalf of a participant to a list of email addresses. Sending invites via the API requires a **verified custom email domain** on the program. Until one is verified, it returns `success: false`.
     *
     * @param string $participantIDOrEmail path param: GrowSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string,
     *   emailAddresses: list<string>,
     *   messageText: string,
     * }|ParticipantSendInvitesParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantSendInvitesResponse>
     *
     * @throws APIException
     */
    public function sendInvites(
        string $participantIDOrEmail,
        array|ParticipantSendInvitesParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantSendInvitesParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'campaign/%1$s/participant/%2$s/invites', $id, $participantIDOrEmail,
            ],
            body: (object) array_diff_key($parsed, array_flip(['id'])),
            options: $options,
            convert: ParticipantSendInvitesResponse::class,
        );
    }

    /**
     * @api
     *
     * Triggers referral credit for an existing referred participant by GrowSurf participant ID or email address. Optionally pass `delayInDays` to hold the credit for a number of days before it is awarded (for example, to cover your own refund window). A delayed trigger can be cancelled before it is awarded with the Cancel delayed referral trigger request (DELETE on this same path).
     *
     * @param string $participantIDOrEmail growSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string, delayInDays?: int|null
     * }|ParticipantTriggerReferralParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantTriggerReferralResponse>
     *
     * @throws APIException
     */
    public function triggerReferral(
        string $participantIDOrEmail,
        array|ParticipantTriggerReferralParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantTriggerReferralParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['campaign/%1$s/participant/%2$s/ref', $id, $participantIDOrEmail],
            body: (object) array_diff_key($parsed, array_flip(['id'])),
            options: $options,
            convert: ParticipantTriggerReferralResponse::class,
        );
    }

    /**
     * @api
     *
     * Cancels a pending delayed referral trigger for a participant (the companion to a delayed Trigger referral request). Use this to undo a scheduled referral credit before it is awarded, for example when a refund occurs inside your refund window. If the participant has no pending delayed trigger, `success` is returned as `false`.
     *
     * @param string $participantIDOrEmail growSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{id: string}|ParticipantCancelDelayedReferralParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantTriggerReferralResponse>
     *
     * @throws APIException
     */
    public function cancelDelayedReferral(
        string $participantIDOrEmail,
        array|ParticipantCancelDelayedReferralParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantCancelDelayedReferralParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['campaign/%1$s/participant/%2$s/ref', $id, $participantIDOrEmail],
            options: $options,
            convert: ParticipantTriggerReferralResponse::class,
        );
    }

    /**
     * @api
     *
     * Sends an email to a participant. Provide EITHER `emailType` to trigger one of the program's configured email templates, OR `subject` + `body` for a free-form email. Free-form emails are sent with the same compliance handling (company name, postal address, and an unsubscribe link are added automatically, and unsubscribed participants are suppressed). Sending requires the team to be verified by GrowSurf. Requires a **verified custom email domain** on the program (which can be completed in *Program Editor > 3. Emails > Email Settings*). Returns `400` until one is verified. Returns `400` while the program's emails are paused because too many emails bounced or were marked as spam. Goal, winner, commission, and payout emails still send. Resume emails in *Program Editor > 3. Emails*. The email is accepted for delivery. `welcomeNonReferred` can only be sent to advocates or approved, enrolled affiliates in a program that has not ended. Returns `400` for other recipients.
     *
     * @param string $participantIDOrEmail path param: GrowSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string,
     *   body?: string,
     *   emailType?: string,
     *   preheader?: string,
     *   subject?: string,
     * }|ParticipantEmailParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantEmailResponse>
     *
     * @throws APIException
     */
    public function email(
        string $participantIDOrEmail,
        array|ParticipantEmailParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantEmailParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['campaign/%1$s/participant/%2$s/email', $id, $participantIDOrEmail],
            body: (object) array_diff_key($parsed, array_flip(['id'])),
            options: $options,
            convert: ParticipantEmailResponse::class,
        );
    }

    /**
     * @api
     *
     * Retrieves analytics for one participant. Add `activation` to `include` for covered enrollment and first-milestone values. Unknown pre-coverage history stays `null` with an explicit state and reason. Use `activation,series` for covered `portalViews` and `shareActions` alongside existing activity counters. Existing `email` and series-window behavior is unchanged.
     *
     * @param string $participantIDOrEmail growSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string,
     *   days?: int,
     *   endDate?: int,
     *   include?: string,
     *   interval?: Interval|value-of<Interval>,
     *   startDate?: int,
     * }|ParticipantRetrieveAnalyticsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantGetAnalyticsResponse>
     *
     * @throws APIException
     */
    public function retrieveAnalytics(
        string $participantIDOrEmail,
        array|ParticipantRetrieveAnalyticsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantRetrieveAnalyticsParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'campaign/%1$s/participant/%2$s/analytics', $id, $participantIDOrEmail,
            ],
            query: $parsed,
            options: $options,
            convert: ParticipantGetAnalyticsResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns a participant's activity logs, most recent first (offset/limit paginated).
     *
     * @param string $participantIDOrEmail path param: GrowSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string, limit?: int, offset?: int
     * }|ParticipantListActivityLogsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantListActivityLogsResponse>
     *
     * @throws APIException
     */
    public function listActivityLogs(
        string $participantIDOrEmail,
        array|ParticipantListActivityLogsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantListActivityLogsParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'campaign/%1$s/participant/%2$s/activity-logs',
                $id,
                $participantIDOrEmail,
            ],
            query: $parsed,
            options: $options,
            convert: ParticipantListActivityLogsResponse::class,
        );
    }

    /**
     * @api
     *
     * Returns a participant's payout-destination status across every payout provider enabled for the program (PayPal and/or Wise). For each provider it reports the current status, the confirmed claim email, the legal recipient type, and — when a delivery bounced or a recipient was invalidated — the repair reason. `activeProvider` is the provider that currently gets paid, or `null` until the participant confirms one.
     *
     * @param string $participantIDOrEmail growSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{id: string}|ParticipantGetPayoutDestinationParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantGetPayoutDestinationResponse>
     *
     * @throws APIException
     */
    public function getPayoutDestination(
        string $participantIDOrEmail,
        array|ParticipantGetPayoutDestinationParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantGetPayoutDestinationParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'campaign/%1$s/participant/%2$s/payout-destination',
                $id,
                $participantIDOrEmail,
            ],
            options: $options,
            convert: ParticipantGetPayoutDestinationResponse::class,
        );
    }

    /**
     * @api
     *
     * Sends the participant a one-time link to confirm their payout destination for the chosen provider. Only the participant can open the link and confirm — this endpoint just triggers the message. The provider must be enabled for the program.
     *
     * @param string $participantIDOrEmail path param: GrowSurf participant ID or unencoded participant email address (the SDK encodes it automatically)
     * @param array{
     *   id: string,
     *   provider: ParticipantRequestPayoutDestinationConfirmationParams\Provider|value-of<ParticipantRequestPayoutDestinationConfirmationParams\Provider>,
     * }|ParticipantRequestPayoutDestinationConfirmationParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ParticipantRequestPayoutDestinationConfirmationResponse>
     *
     * @throws APIException
     */
    public function requestPayoutDestinationConfirmation(
        string $participantIDOrEmail,
        array|ParticipantRequestPayoutDestinationConfirmationParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ParticipantRequestPayoutDestinationConfirmationParams::parseRequest(
            $params,
            $requestOptions,
        );
        $id = $parsed['id'];
        unset($parsed['id']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'campaign/%1$s/participant/%2$s/payout-destination/request-confirmation',
                $id,
                $participantIDOrEmail,
            ],
            body: (object) array_diff_key($parsed, array_flip(['id'])),
            options: $options,
            convert: ParticipantRequestPayoutDestinationConfirmationResponse::class,
        );
    }
}
