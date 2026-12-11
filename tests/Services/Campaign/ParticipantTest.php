<?php

namespace Tests\Services\Campaign;

use Growsurf\Campaign\Participant\Participant;
use Growsurf\Campaign\Participant\ParticipantBulkDeleteResponse;
use Growsurf\Campaign\Participant\ParticipantDeleteResponse;
use Growsurf\Campaign\Participant\ParticipantEmailResponse;
use Growsurf\Campaign\Participant\ParticipantGetAnalyticsResponse;
use Growsurf\Campaign\Participant\ParticipantGetPayoutDestinationResponse;
use Growsurf\Campaign\Participant\ParticipantListActivityLogsResponse;
use Growsurf\Campaign\Participant\ParticipantListRewardsResponse;
use Growsurf\Campaign\Participant\ParticipantRefundTransactionResponse;
use Growsurf\Campaign\Participant\ParticipantRequestPayoutDestinationConfirmationResponse;
use Growsurf\Campaign\Participant\ParticipantSendInvitesResponse;
use Growsurf\Campaign\Participant\ParticipantTriggerReferralResponse;
use Growsurf\Campaign\Participant\ReferralStatus;
use Growsurf\Campaign\ParticipantCommissionList;
use Growsurf\Campaign\ParticipantPayoutList;
use Growsurf\Campaign\ReferralList;
use Growsurf\Client;
use Growsurf\Core\Util;
use Http\Mock\Client as MockClient;
use Nyholm\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class ParticipantTest extends TestCase
{
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $testUrl = Util::getenv('TEST_API_BASE_URL') ?: 'http://127.0.0.1:4010';
        $client = new Client(apiKey: 'My API Key', baseUrl: $testUrl);

        $this->client = $client;
    }

    #[Test]
    public function testRetrieve(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->retrieve(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Participant::class, $result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->retrieve(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Participant::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->update(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Participant::class, $result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->update(
            'participantIdOrEmail',
            id: 'id',
            affiliateStatus: 'APPROVED',
            email: 'dev@stainless.com',
            firstName: 'Gavin',
            lastName: 'Belson',
            metadata: ['company' => 'bar'],
            notes: 'VIP affiliate — follow up in Q3',
            referralStatus: 'CREDIT_PENDING',
            referredBy: 'referredBy',
            unsubscribed: false,
            vanityKeys: ['_1k--w2KifJ1'],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Participant::class, $result);
    }

    #[Test]
    public function testDelete(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->delete(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantDeleteResponse::class, $result);
    }

    #[Test]
    public function testDeleteWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->delete(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantDeleteResponse::class, $result);
    }

    #[Test]
    public function testBulkMoveReadsOmittedFieldsWithoutAddingThemToJSON(): void
    {
        $payload = [
            'summary' => ['total' => 2, 'groupId' => null, 'movedCount' => 1, 'notFoundCount' => 1, 'duplicateCount' => 0, 'errorCount' => 0],
            'results' => [
                ['index' => 0, 'identifier' => 'p1', 'status' => 'MOVED', 'participantId' => 'p1', 'email' => null],
                ['index' => 1, 'identifier' => 'p2', 'status' => 'NOT_FOUND', 'message' => 'No participant matches this id or email.'],
            ],
        ];
        $json = json_encode($payload, JSON_THROW_ON_ERROR);
        $transport = new MockClient;
        $transport->addResponse(new Response(200, ['Content-Type' => 'application/json'], $json));
        $client = new Client(apiKey: 'fixture', requestOptions: ['transporter' => $transport]);

        $page = $client->campaign->participant->bulkMove('program', participants: ['p1', 'p2'], groupID: null);
        [$moved, $missing] = $page->results;
        $this->assertNull($moved->message);
        $this->assertNull($moved->email);
        $this->assertNull($missing->email);
        $this->assertNull($missing->participantID);
        $this->assertJsonStringEqualsJsonString($json, json_encode($page, JSON_THROW_ON_ERROR));
    }

    #[Test]
    public function testBulkDelete(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->bulkDelete(
            'id',
            participants: ['gavin@hooli.com', 'f8g9nl']
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantBulkDeleteResponse::class, $result);
    }

    #[Test]
    public function testBulkDeleteWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->bulkDelete(
            'id',
            participants: ['gavin@hooli.com', 'f8g9nl']
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantBulkDeleteResponse::class, $result);
    }

    #[Test]
    public function testAdd(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->add(
            'id',
            email: 'dev@stainless.com'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Participant::class, $result);
    }

    #[Test]
    public function testAddWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->add(
            'id',
            email: 'dev@stainless.com',
            fingerprint: 'fingerprint',
            firstName: 'firstName',
            ipAddress: 'ipAddress',
            isAffiliate: true,
            lastName: 'lastName',
            metadata: ['foo' => 'bar'],
            mobileInstanceID: 'mobileInstanceId',
            referralStatus: 'CREDIT_PENDING',
            referredBy: 'referredBy',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(Participant::class, $result);
    }

    #[Test]
    public function testListCommissions(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->listCommissions(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantCommissionList::class, $result);
    }

    #[Test]
    public function testListCommissionsWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->listCommissions(
            'participantIdOrEmail',
            id: 'id',
            limit: 1,
            nextID: 'nextId',
            status: 'PENDING',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantCommissionList::class, $result);
    }

    #[Test]
    public function testListPayouts(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->listPayouts(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantPayoutList::class, $result);
    }

    #[Test]
    public function testListPayoutsWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->listPayouts(
            'participantIdOrEmail',
            id: 'id',
            limit: 1,
            nextID: 'nextId',
            status: 'UPCOMING',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantPayoutList::class, $result);
    }

    #[Test]
    public function testListReferrals(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->listReferrals(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ReferralList::class, $result);
    }

    #[Test]
    public function testListReferralsWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->listReferrals(
            'participantIdOrEmail',
            id: 'id',
            desc: true,
            email: 'email',
            firstName: 'firstName',
            lastName: 'lastName',
            limit: 1,
            nextID: 'nextId',
            offset: 0,
            referralStatus: ReferralStatus::CREDIT_PENDING,
            sortBy: 'updatedAt',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ReferralList::class, $result);
    }

    #[Test]
    public function testListRewards(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->listRewards(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantListRewardsResponse::class, $result);
    }

    #[Test]
    public function testListRewardsWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->listRewards(
            'participantIdOrEmail',
            id: 'id',
            limit: 1,
            nextID: 'nextId'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantListRewardsResponse::class, $result);
    }

    #[Test]
    public function testRecordTransaction(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->recordTransaction(
            'participantIdOrEmail',
            id: 'id',
            currency: 'USD',
            grossAmount: 9900
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNotNull($result);
    }

    #[Test]
    public function testRecordTransactionWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->recordTransaction(
            'participantIdOrEmail',
            id: 'id',
            currency: 'USD',
            grossAmount: 9900,
            amountCashNet: 7900,
            amountPaid: 0,
            chargeID: 'chargeId',
            customerID: 'customerId',
            description: 'Renewal for Pro subscription',
            externalID: 'externalId',
            invoiceID: 'invoice_54',
            invoiceSubtotalExcludingTax: 0,
            invoiceTotal: 0,
            invoiceTotalExcludingTax: 0,
            netAmount: 0,
            orderID: 'orderId',
            paidAt: 1733702400000,
            paymentID: 'paymentId',
            paymentIntentID: 'paymentIntentId',
            subscriptionID: 'subscriptionId',
            taxAmount: 0,
            totalTaxAmount: 0,
            totalTaxAmounts: [['foo' => 'bar']],
            totalTaxes: [['foo' => 'bar']],
            transactionID: 'transactionId',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNotNull($result);
    }

    #[Test]
    public function testRefundTransaction(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->refundTransaction(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantRefundTransactionResponse::class, $result);
    }

    #[Test]
    public function testRefundTransactionWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->refundTransaction(
            'participantIdOrEmail',
            id: 'id',
            amendmentType: 'REFUND',
            amount: 9900,
            amountRefunded: 9900,
            chargeID: 'chargeId',
            currency: 'USD',
            description: 'Customer refunded the Pro subscription',
            externalID: 'externalId',
            invoiceID: 'invoice_54',
            orderID: 'orderId',
            paymentID: 'paymentId',
            paymentIntentID: 'paymentIntentId',
            refundAmount: 9900,
            refundID: 'refundId',
            refundStatus: 'canceled',
            transactionID: 'transactionId',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantRefundTransactionResponse::class, $result);
    }

    #[Test]
    public function testSendInvites(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->sendInvites(
            'participantIdOrEmail',
            id: 'id',
            emailAddresses: ['erlich@aviato.com'],
            messageText: '{{referrerFirstName}} invited you with {{referrerShareUrl}}.',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantSendInvitesResponse::class, $result);
    }

    #[Test]
    public function testSendInvitesWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->sendInvites(
            'participantIdOrEmail',
            id: 'id',
            emailAddresses: ['erlich@aviato.com'],
            messageText: '{{referrerFirstName}} invited you with {{referrerShareUrl}}.',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantSendInvitesResponse::class, $result);
    }

    #[Test]
    public function testTriggerReferral(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->triggerReferral(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantTriggerReferralResponse::class, $result);
    }

    #[Test]
    public function testTriggerReferralWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->triggerReferral(
            'participantIdOrEmail',
            id: 'id',
            delayInDays: 14
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantTriggerReferralResponse::class, $result);
    }

    #[Test]
    public function testCancelDelayedReferral(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->cancelDelayedReferral(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantTriggerReferralResponse::class, $result);
    }

    #[Test]
    public function testCancelDelayedReferralWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->cancelDelayedReferral(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantTriggerReferralResponse::class, $result);
    }

    #[Test]
    public function testEmail(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->email(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantEmailResponse::class, $result);
    }

    #[Test]
    public function testEmailWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->email(
            'participantIdOrEmail',
            id: 'id',
            body: "<p>Hi {{firstName}}, thanks for spreading the word — you're at {{referrals}} referrals!</p>",
            subject: 'A quick update from Pied Piper',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantEmailResponse::class, $result);
    }

    #[Test]
    public function testRetrieveAnalytics(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->retrieveAnalytics(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantGetAnalyticsResponse::class, $result);
    }

    #[Test]
    public function testRetrieveAnalyticsWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->retrieveAnalytics(
            'participantIdOrEmail',
            id: 'id',
            days: 365,
            include: 'series',
            interval: 'day',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantGetAnalyticsResponse::class, $result);
    }

    #[Test]
    public function testListActivityLogs(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->listActivityLogs(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantListActivityLogsResponse::class, $result);
    }

    #[Test]
    public function testListActivityLogsWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->listActivityLogs(
            'participantIdOrEmail',
            id: 'id',
            limit: 20,
            offset: 0,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantListActivityLogsResponse::class, $result);
    }

    #[Test]
    public function testGetPayoutDestination(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->getPayoutDestination(
            'participantIdOrEmail',
            id: 'id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantGetPayoutDestinationResponse::class, $result);
    }

    #[Test]
    public function testRequestPayoutDestinationConfirmation(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->campaign->participant->requestPayoutDestinationConfirmation(
            'participantIdOrEmail',
            id: 'id',
            provider: 'PAYPAL',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(ParticipantRequestPayoutDestinationConfirmationResponse::class, $result);
    }
}
