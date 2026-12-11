<?php

declare(strict_types=1);

namespace Tests\Models;

use Growsurf\Campaign\AffiliateApplication;
use Growsurf\Campaign\AffiliateApplication\RiskLevel;
use Growsurf\Campaign\AffiliateApplicationAnswer;
use Growsurf\Campaign\AffiliateApplicationAnswer\Type;
use Growsurf\Campaign\AffiliateInvite;
use Growsurf\Campaign\ParticipantPayoutList\Payout;
use Growsurf\Core\Attributes\Optional;
use Growsurf\Core\Attributes\Required;
use Growsurf\Core\Conversion;
use PHPUnit\Framework\TestCase;
use Tests\SerializationAssertions;

/**
 * @internal
 *
 * @coversNothing
 */
final class AffiliateNullabilityTest extends TestCase
{
    use SerializationAssertions;

    public function testUpcomingPayoutRoundTripsNullTimestamps(): void
    {
        $payload = [
            'id' => 'ucpo_comm_single',
            'participantId' => 'a',
            'commissionIds' => ['comm_single'],
            'status' => 'UPCOMING',
            'amount' => 120,
            'currencyISO' => 'USD',
            'createdAt' => 1767225600000,
            'exchangeRateAt' => null,
            'queuedAt' => null,
            'issuedAt' => null,
            'failedAt' => null,
            'reversedAt' => null,
        ];

        $payout = Conversion::coerce(Payout::class, value: $payload);
        self::assertJsonStringEqualsJsonString(
            json_encode($payload, JSON_THROW_ON_ERROR),
            json_encode($payout, JSON_THROW_ON_ERROR),
        );
    }

    public function testAffiliateApplicationHydratesAndSetsExplicitNulls(): void
    {
        $payload = [
            'id' => 'application-id',
            'answers' => [],
            'createdAt' => 1,
            'decidedAt' => null,
            'email' => null,
            'firstName' => null,
            'lastName' => null,
            'participantId' => null,
            'reapplyAllowedAt' => null,
            'rejectionReason' => null,
            'reviewedAt' => null,
            'riskLevel' => null,
            'status' => 'PENDING',
            'termsAcceptedAt' => null,
        ];

        $application = Conversion::coerce(
            AffiliateApplication::class,
            value: $payload,
        );

        self::assertInstanceOf(AffiliateApplication::class, $application);
        self::assertSame($payload, $application->jsonSerialize());

        $withNulls = AffiliateApplication::with(
            id: 'application-id',
            answers: [],
            createdAt: 1,
            decidedAt: null,
            email: null,
            firstName: null,
            lastName: null,
            participantID: null,
            reapplyAllowedAt: null,
            rejectionReason: null,
            reviewedAt: null,
            riskLevel: null,
            status: 'PENDING',
            termsAcceptedAt: null,
        );

        self::assertSame($payload, $withNulls->jsonSerialize());
        self::assertNull($withNulls->withTermsAcceptedAt(null)->termsAcceptedAt);
        $this->assertRequiredNullableMetadata(AffiliateApplication::class, [
            'decidedAt',
            'email',
            'firstName',
            'lastName',
            'participantID',
            'reapplyAllowedAt',
            'rejectionReason',
            'reviewedAt',
            'riskLevel',
            'termsAcceptedAt',
        ]);
    }

    public function testAffiliateApplicationRiskLevelUsesPublishedEnum(): void
    {
        $application = AffiliateApplication::with(
            id: 'application-id',
            answers: [],
            createdAt: 1,
            decidedAt: null,
            email: null,
            firstName: null,
            lastName: null,
            participantID: null,
            reapplyAllowedAt: null,
            rejectionReason: null,
            reviewedAt: null,
            riskLevel: RiskLevel::LOW,
            status: 'PENDING',
            termsAcceptedAt: null,
        );

        self::assertSame('LOW', self::serializedFields($application)['riskLevel']);
    }

    public function testAffiliateApplicationAnswersUseSavedFormScalarTypes(): void
    {
        $answers = [
            AffiliateApplicationAnswer::with(
                fieldID: 'website',
                label: 'Website',
                type: Type::URL,
                value: 'https://example.com',
            ),
            AffiliateApplicationAnswer::with(
                fieldID: 'country',
                label: 'Country',
                type: Type::COUNTRY,
                value: 'US',
            ),
            AffiliateApplicationAnswer::with(
                fieldID: 'audience-size',
                label: 'Audience size',
                type: Type::NUMBER,
                value: 1000,
            ),
            AffiliateApplicationAnswer::with(
                fieldID: 'terms',
                label: 'I agree',
                type: Type::CHECKBOX,
                value: true,
            ),
        ];

        $serializedAnswers = array_map(
            static fn (AffiliateApplicationAnswer $answer): array => self::serializedFields($answer),
            $answers,
        );

        self::assertSame(
            ['url', 'country', 'number', 'checkbox'],
            array_column($serializedAnswers, 'type'),
        );
        self::assertSame(
            ['https://example.com', 'US', 1000, true],
            array_column($serializedAnswers, 'value'),
        );
    }

    public function testAffiliateApplicationFieldsAreRequired(): void
    {
        foreach (
            [
                'id',
                'answers',
                'createdAt',
                'decidedAt',
                'email',
                'firstName',
                'lastName',
                'participantID',
                'reapplyAllowedAt',
                'rejectionReason',
                'reviewedAt',
                'riskLevel',
                'status',
                'termsAcceptedAt',
            ] as $property
        ) {
            self::assertCount(
                1,
                (new \ReflectionProperty(AffiliateApplication::class, $property))
                    ->getAttributes(Required::class),
            );
        }

        foreach (['fieldID', 'label', 'type', 'value'] as $property) {
            self::assertCount(
                1,
                (new \ReflectionProperty(AffiliateApplicationAnswer::class, $property))
                    ->getAttributes(Required::class),
            );
        }
    }

    public function testAffiliateApplicationOmitsRemovedStructuredFields(): void
    {
        $removedProperties = [
            'audience',
            'country',
            'experience',
            'promotionChannels',
            'socialURLs',
            'websiteURL',
        ];

        foreach ($removedProperties as $property) {
            self::assertFalse(property_exists(AffiliateApplication::class, $property));
        }
    }

    public function testAffiliateInviteHydratesAndSetsExplicitNulls(): void
    {
        $payload = [
            'acceptedAt' => null,
            'firstName' => null,
            'lastName' => null,
            'revokedAt' => null,
        ];

        $invite = Conversion::coerce(AffiliateInvite::class, value: $payload);

        self::assertInstanceOf(AffiliateInvite::class, $invite);
        self::assertSame($payload, $invite->jsonSerialize());

        $withNulls = AffiliateInvite::with()
            ->withAcceptedAt(null)
            ->withFirstName(null)
            ->withLastName(null)
            ->withRevokedAt(null)
        ;

        self::assertSame($payload, $withNulls->jsonSerialize());
        $this->assertNullableMetadata(AffiliateInvite::class, [
            'acceptedAt',
            'firstName',
            'lastName',
            'revokedAt',
        ]);
    }

    /**
     * @param class-string $model
     * @param list<string> $properties
     */
    private function assertNullableMetadata(
        string $model,
        array $properties
    ): void {
        foreach ($properties as $property) {
            $attributes = (new \ReflectionProperty($model, $property))
                ->getAttributes(Optional::class)
            ;

            self::assertCount(1, $attributes);
            self::assertTrue(
                $attributes[0]->newInstance()->nullable,
                "{$model}::\${$property} must declare nullable hydration metadata",
            );
        }
    }

    /**
     * @param class-string $model
     * @param list<string> $properties
     */
    private function assertRequiredNullableMetadata(
        string $model,
        array $properties
    ): void {
        foreach ($properties as $property) {
            $attributes = (new \ReflectionProperty($model, $property))
                ->getAttributes(Required::class)
            ;

            self::assertCount(1, $attributes);
            self::assertTrue(
                $attributes[0]->newInstance()->nullable,
                "{$model}::\${$property} must declare nullable hydration metadata",
            );
        }
    }
}
