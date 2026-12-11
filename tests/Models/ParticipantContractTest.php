<?php

declare(strict_types=1);

namespace Tests\Models;

use Growsurf\Campaign\CampaignCreateMobileParticipantTokenParams;
use Growsurf\Campaign\Participant\Participant;
use Growsurf\Campaign\Participant\ParticipantBulkDeleteResponse\Result;
use Growsurf\Campaign\Participant\ParticipantReward;
use Growsurf\Campaign\ParticipantCommissionList\Commission;
use Growsurf\Core\Conversion;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\SerializationAssertions;

/**
 * @internal
 *
 * @coversNothing
 */
final class ParticipantContractTest extends TestCase
{
    use SerializationAssertions;

    /**
     * @param class-string<Commission|ParticipantReward|Result> $modelClass
     * @param array<string, mixed> $row
     */
    #[DataProvider('optionalResponseFields')]
    public function testReadingOptionalResponseFieldPreservesItsPresence(
        string $modelClass,
        array $row,
        string $field,
    ): void {
        $omitted = Conversion::coerce($modelClass, value: $row);
        self::assertInstanceOf($modelClass, $omitted);
        self::assertNull($omitted->{$field});
        self::assertArrayNotHasKey($field, self::serializedFields($omitted));

        $explicit = Conversion::coerce($modelClass, value: $row + [$field => null]);
        self::assertInstanceOf($modelClass, $explicit);
        self::assertNull($explicit->{$field});
        $json = self::serializedFields($explicit);
        self::assertArrayHasKey($field, $json);
        self::assertNull($json[$field]);
    }

    /** @return array<string, array{class-string, array<string, mixed>, string}> */
    public static function optionalResponseFields(): array
    {
        return [
            'commission' => [Commission::class, [
                'id' => 'comm_1', 'referrerId' => 'referrer', 'referredId' => 'friend',
                'event' => 'LEAD', 'amount' => 50, 'saleAmount' => null, 'currencyISO' => 'USD',
                'status' => 'PENDING', 'createdAt' => 1,
            ], 'paidAt'],
            'reward' => [ParticipantReward::class, [
                'id' => 'earned', 'rewardId' => 'reward', 'status' => 'PENDING',
            ], 'fulfilledAt'],
            'bulk delete' => [Result::class, [
                'index' => 0, 'identifier' => 'person', 'status' => 'DELETED', 'participantId' => 'person',
            ], 'email'],
        ];
    }

    public function testAffiliateParticipantCanOmitShareURL(): void
    {
        $participant = Conversion::coerce(
            Participant::class,
            value: [
                'id' => 'participant-id',
                'email' => 'affiliate@example.com',
                'monthlyRank' => 0,
                'monthlyReferralCount' => 0,
                'rank' => 0,
                'referralCount' => 0,
                'rewards' => [],
            ],
        );

        self::assertInstanceOf(Participant::class, $participant);
        self::assertArrayNotHasKey('shareUrl', self::serializedFields($participant));
    }

    public function testMobileParticipantTokenAcceptsIsAffiliate(): void
    {
        $params = CampaignCreateMobileParticipantTokenParams::with(
            email: 'affiliate@example.com',
            isAffiliate: true,
        );

        self::assertTrue($params->isAffiliate);
        self::assertTrue(self::serializedFields($params)['isAffiliate']);
    }
}
