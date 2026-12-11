<?php

declare(strict_types=1);

namespace Growsurf\Campaign\Participant;

use Growsurf\Campaign\Language;
use Growsurf\Campaign\Participant\Participant\PayoutSettings;
use Growsurf\Campaign\Participant\Participant\Referrer;
use Growsurf\Campaign\RewardGroupSource;
use Growsurf\Core\Attributes\Optional;
use Growsurf\Core\Attributes\Required;
use Growsurf\Core\Concerns\InitializesOptionalResponseFields;
use Growsurf\Core\Contracts\BaseModel;
use Growsurf\Core\Conversion\MapOf;

/**
 * @phpstan-import-type ParticipantRewardShape from \Growsurf\Campaign\Participant\ParticipantReward
 * @phpstan-import-type PayoutSettingsShape from \Growsurf\Campaign\Participant\Participant\PayoutSettings
 * @phpstan-import-type ReferrerShape from \Growsurf\Campaign\Participant\Participant\Referrer
 *
 * @phpstan-type ParticipantShape = array{
 *   id: string,
 *   email: string,
 *   monthlyRank: int,
 *   monthlyReferralCount: int,
 *   rank: int,
 *   referralCount: int,
 *   rewards: list<ParticipantReward|ParticipantRewardShape>,
 *   shareURL?: string|null,
 *   affiliateEnrollmentSource?: string|null,
 *   affiliateStatus?: string|null,
 *   allMatchingFraudsters?: list<array<string,mixed>>|null,
 *   createdAt?: int|null,
 *   fingerprint?: string|null,
 *   firstName?: string|null,
 *   fraudReasonCode?: string|null,
 *   fraudRiskLevel?: null|FraudRiskLevel|value-of<FraudRiskLevel>,
 *   groupID?: string|null,
 *   groupSource?: null|RewardGroupSource|value-of<RewardGroupSource>,
 *   impressionCount?: int|null,
 *   inviteCount?: int|null,
 *   ipAddress?: string|null,
 *   isAffiliate?: bool|null,
 *   isNew?: bool|null,
 *   isWinner?: bool|null,
 *   language?: null|Language|value-of<Language>,
 *   lastName?: string|null,
 *   leadCount?: int|null,
 *   metadata?: array<string,mixed>|null,
 *   mobileInstanceID?: string|null,
 *   monthlyReferrals?: list<string>|null,
 *   notes?: string|null,
 *   payoutSettings?: null|PayoutSettings|PayoutSettingsShape,
 *   paypalEmailAddress?: string|null,
 *   prevMonthlyRank?: int|null,
 *   prevMonthlyReferralCount?: int|null,
 *   referralLeadQualifiedAt?: int|null,
 *   referrals?: list<string>|null,
 *   referralSource?: null|ReferralSource|value-of<ReferralSource>,
 *   referralStatus?: null|ReferralStatus|value-of<ReferralStatus>,
 *   referredBy?: string|null,
 *   referrer?: null|Referrer|ReferrerShape,
 *   shareCount?: array<string,int>|null,
 *   uniqueImpressionCount?: int|null,
 *   unreadCommissionsCount?: int|null,
 *   unreadPayoutsCount?: int|null,
 *   unsubscribed?: bool|null,
 *   vanityKeys?: list<string>|null,
 * }
 */
final class Participant implements BaseModel
{
    /** @use InitializesOptionalResponseFields<ParticipantShape> */
    use InitializesOptionalResponseFields;

    #[Required]
    public string $id;

    #[Required]
    public string $email;

    #[Required]
    public int $monthlyRank;

    #[Required]
    public int $monthlyReferralCount;

    #[Required]
    public int $rank;

    #[Required]
    public int $referralCount;

    /** @var list<ParticipantReward> $rewards */
    #[Required(list: ParticipantReward::class)]
    public array $rewards;

    /**
     * The unique share URL of the participant. Omitted for affiliate program participants who are not approved affiliates.
     */
    #[Optional('shareUrl')]
    public ?string $shareURL;

    /**
     * Affiliate programs only. How the affiliate enrolled (`OPEN_ENROLLMENT`, `APPLICATION`, `PARTICIPANT_AUTH`, `INVITE`, `REST_API`, `CSV`, or `DASHBOARD`). `null` when not recorded.
     */
    #[Optional(nullable: true)]
    public ?string $affiliateEnrollmentSource;

    /**
     * Affiliate programs only. The enrolled affiliate's status (`APPROVED`, `SUSPENDED`, or `BANNED`). `null` for participants who are not affiliates.
     */
    #[Optional(nullable: true)]
    public ?string $affiliateStatus;

    /** @var list<array<string,mixed>>|null $allMatchingFraudsters */
    #[Optional(list: new MapOf('mixed'))]
    public ?array $allMatchingFraudsters;

    #[Optional]
    public ?int $createdAt;

    #[Optional(nullable: true)]
    public ?string $fingerprint;

    #[Optional(nullable: true)]
    public ?string $firstName;

    #[Optional]
    public ?string $fraudReasonCode;

    /** @var value-of<FraudRiskLevel>|null $fraudRiskLevel */
    #[Optional(enum: FraudRiskLevel::class)]
    public ?string $fraudRiskLevel;

    /**
     * The participant's group (`grp_…`), or `null` for Default. Their new referrals earn this group's rewards.
     */
    #[Optional('groupId', nullable: true)]
    public ?string $groupID;

    /**
     * How the participant got into their group. `null` when no group placement was ever made.
     *
     * @var value-of<RewardGroupSource>|null $groupSource
     */
    #[Optional(enum: RewardGroupSource::class, nullable: true)]
    public ?string $groupSource;

    #[Optional]
    public ?int $impressionCount;

    #[Optional]
    public ?int $inviteCount;

    #[Optional(nullable: true)]
    public ?string $ipAddress;

    /**
     * Affiliate programs only. Whether this participant is an enrolled affiliate. A referred customer who has not joined the program is `false`.
     */
    #[Optional]
    public ?bool $isAffiliate;

    #[Optional]
    public ?bool $isNew;

    #[Optional]
    public ?bool $isWinner;

    /**
     * The language of the participant's portal and program emails. The program's base language unless the participant (or you) picked another of the program's languages.
     *
     * @var value-of<Language>|null $language
     */
    #[Optional(enum: Language::class)]
    public ?string $language;

    #[Optional(nullable: true)]
    public ?string $lastName;

    /**
     * The number of pending referrals the participant made that have not converted into successful referrals yet.
     */
    #[Optional]
    public ?int $leadCount;

    /**
     * Shallow custom metadata object.
     *
     * @var array<string,mixed>|null $metadata
     */
    #[Optional(map: 'mixed')]
    public ?array $metadata;

    /**
     * App-install scoped mobile identifier used for anti-fraud matching when provided by native mobile apps. The official mobile SDKs generate this as a lowercase UUID. Not stored when strict GDPR/CCPA mode is enabled.
     */
    #[Optional('mobileInstanceId', nullable: true)]
    public ?string $mobileInstanceID;

    /** @var list<string>|null $monthlyReferrals */
    #[Optional(list: 'string')]
    public ?array $monthlyReferrals;

    #[Optional(nullable: true)]
    public ?string $notes;

    /**
     * Payout-related actions the participant must complete before a payout can be released (e.g. configuring a payout destination or submitting a W-9/W-8 tax form). Always present; the requiredActions array is empty when no action is required.
     */
    #[Optional]
    public ?PayoutSettings $payoutSettings;

    #[Optional]
    public ?string $paypalEmailAddress;

    #[Optional]
    public ?int $prevMonthlyRank;

    #[Optional]
    public ?int $prevMonthlyReferralCount;

    /**
     * When this referred signup counted as a lead for the referrer, in Unix milliseconds. Set only when the program's `referralTrigger` is `CUSTOM`. Lead-event Campaign Rewards and commissions use it.
     */
    #[Optional(nullable: true)]
    public ?int $referralLeadQualifiedAt;

    /** @var list<string>|null $referrals */
    #[Optional(list: 'string')]
    public ?array $referrals;

    /** @var value-of<ReferralSource>|null $referralSource */
    #[Optional(enum: ReferralSource::class)]
    public ?string $referralSource;

    /** @var value-of<ReferralStatus>|null $referralStatus */
    #[Optional(enum: ReferralStatus::class)]
    public ?string $referralStatus;

    #[Optional]
    public ?string $referredBy;

    #[Optional(nullable: true)]
    public ?Referrer $referrer;

    /** @var array<string,int>|null $shareCount */
    #[Optional(map: 'int')]
    public ?array $shareCount;

    #[Optional]
    public ?int $uniqueImpressionCount;

    #[Optional]
    public ?int $unreadCommissionsCount;

    #[Optional]
    public ?int $unreadPayoutsCount;

    #[Optional]
    public ?bool $unsubscribed;

    /** @var list<string>|null $vanityKeys */
    #[Optional(list: 'string')]
    public ?array $vanityKeys;

    /**
     * `new Participant()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Participant::with(
     *   id: ...,
     *   email: ...,
     *   monthlyRank: ...,
     *   monthlyReferralCount: ...,
     *   rank: ...,
     *   referralCount: ...,
     *   rewards: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Participant)
     *   ->withID(...)
     *   ->withEmail(...)
     *   ->withMonthlyRank(...)
     *   ->withMonthlyReferralCount(...)
     *   ->withRank(...)
     *   ->withReferralCount(...)
     *   ->withRewards(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<ParticipantReward|ParticipantRewardShape> $rewards
     * @param list<array<string,mixed>>|null $allMatchingFraudsters
     * @param FraudRiskLevel|value-of<FraudRiskLevel>|null $fraudRiskLevel
     * @param array<string,mixed>|null $metadata
     * @param list<string>|null $monthlyReferrals
     * @param PayoutSettings|PayoutSettingsShape|null $payoutSettings
     * @param list<string>|null $referrals
     * @param ReferralSource|value-of<ReferralSource>|null $referralSource
     * @param ReferralStatus|value-of<ReferralStatus>|null $referralStatus
     * @param Referrer|ReferrerShape|null $referrer
     * @param array<string,int>|null $shareCount
     * @param list<string>|null $vanityKeys
     * @param Language|value-of<Language>|null $language
     * @param RewardGroupSource|value-of<RewardGroupSource>|null $groupSource
     */
    public static function with(
        string $id,
        string $email,
        int $monthlyRank,
        int $monthlyReferralCount,
        int $rank,
        int $referralCount,
        array $rewards,
        ?string $shareURL = null,
        ?string $affiliateEnrollmentSource = null,
        ?string $affiliateStatus = null,
        ?array $allMatchingFraudsters = null,
        ?int $createdAt = null,
        ?string $fingerprint = null,
        ?string $firstName = null,
        ?string $fraudReasonCode = null,
        FraudRiskLevel|string|null $fraudRiskLevel = null,
        ?int $impressionCount = null,
        ?int $inviteCount = null,
        ?string $ipAddress = null,
        ?bool $isAffiliate = null,
        ?bool $isNew = null,
        ?bool $isWinner = null,
        ?string $lastName = null,
        ?int $leadCount = null,
        ?array $metadata = null,
        ?string $mobileInstanceID = null,
        ?array $monthlyReferrals = null,
        ?string $notes = null,
        PayoutSettings|array|null $payoutSettings = null,
        ?string $paypalEmailAddress = null,
        ?int $prevMonthlyRank = null,
        ?int $prevMonthlyReferralCount = null,
        ?array $referrals = null,
        ReferralSource|string|null $referralSource = null,
        ReferralStatus|string|null $referralStatus = null,
        ?string $referredBy = null,
        Referrer|array|null $referrer = null,
        ?array $shareCount = null,
        ?int $uniqueImpressionCount = null,
        ?int $unreadCommissionsCount = null,
        ?int $unreadPayoutsCount = null,
        ?bool $unsubscribed = null,
        ?array $vanityKeys = null,
        Language|string|null $language = null,
        ?int $referralLeadQualifiedAt = null,
        ?string $groupID = null,
        RewardGroupSource|string|null $groupSource = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['email'] = $email;
        $self['monthlyRank'] = $monthlyRank;
        $self['monthlyReferralCount'] = $monthlyReferralCount;
        $self['rank'] = $rank;
        $self['referralCount'] = $referralCount;
        $self['rewards'] = $rewards;

        null !== $shareURL && $self['shareURL'] = $shareURL;
        null !== $affiliateEnrollmentSource && $self['affiliateEnrollmentSource'] = $affiliateEnrollmentSource;
        null !== $affiliateStatus && $self['affiliateStatus'] = $affiliateStatus;
        null !== $allMatchingFraudsters && $self['allMatchingFraudsters'] = $allMatchingFraudsters;
        null !== $createdAt && $self['createdAt'] = $createdAt;
        null !== $fingerprint && $self['fingerprint'] = $fingerprint;
        null !== $firstName && $self['firstName'] = $firstName;
        null !== $fraudReasonCode && $self['fraudReasonCode'] = $fraudReasonCode;
        null !== $fraudRiskLevel && $self['fraudRiskLevel'] = $fraudRiskLevel;
        null !== $impressionCount && $self['impressionCount'] = $impressionCount;
        null !== $inviteCount && $self['inviteCount'] = $inviteCount;
        null !== $ipAddress && $self['ipAddress'] = $ipAddress;
        null !== $isAffiliate && $self['isAffiliate'] = $isAffiliate;
        null !== $isNew && $self['isNew'] = $isNew;
        null !== $isWinner && $self['isWinner'] = $isWinner;
        null !== $language && $self['language'] = $language;
        null !== $lastName && $self['lastName'] = $lastName;
        null !== $leadCount && $self['leadCount'] = $leadCount;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $mobileInstanceID && $self['mobileInstanceID'] = $mobileInstanceID;
        null !== $monthlyReferrals && $self['monthlyReferrals'] = $monthlyReferrals;
        null !== $notes && $self['notes'] = $notes;
        null !== $payoutSettings && $self['payoutSettings'] = $payoutSettings;
        null !== $paypalEmailAddress && $self['paypalEmailAddress'] = $paypalEmailAddress;
        null !== $prevMonthlyRank && $self['prevMonthlyRank'] = $prevMonthlyRank;
        null !== $prevMonthlyReferralCount && $self['prevMonthlyReferralCount'] = $prevMonthlyReferralCount;
        null !== $referralLeadQualifiedAt && $self['referralLeadQualifiedAt'] = $referralLeadQualifiedAt;
        null !== $referrals && $self['referrals'] = $referrals;
        null !== $referralSource && $self['referralSource'] = $referralSource;
        null !== $referralStatus && $self['referralStatus'] = $referralStatus;
        null !== $referredBy && $self['referredBy'] = $referredBy;
        null !== $referrer && $self['referrer'] = $referrer;
        null !== $shareCount && $self['shareCount'] = $shareCount;
        null !== $uniqueImpressionCount && $self['uniqueImpressionCount'] = $uniqueImpressionCount;
        null !== $unreadCommissionsCount && $self['unreadCommissionsCount'] = $unreadCommissionsCount;
        null !== $unreadPayoutsCount && $self['unreadPayoutsCount'] = $unreadPayoutsCount;
        null !== $unsubscribed && $self['unsubscribed'] = $unsubscribed;
        null !== $vanityKeys && $self['vanityKeys'] = $vanityKeys;
        null !== $groupID && $self['groupID'] = $groupID;
        null !== $groupSource && $self['groupSource'] = $groupSource;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    public function withMonthlyRank(int $monthlyRank): self
    {
        $self = clone $this;
        $self['monthlyRank'] = $monthlyRank;

        return $self;
    }

    public function withMonthlyReferralCount(int $monthlyReferralCount): self
    {
        $self = clone $this;
        $self['monthlyReferralCount'] = $monthlyReferralCount;

        return $self;
    }

    public function withRank(int $rank): self
    {
        $self = clone $this;
        $self['rank'] = $rank;

        return $self;
    }

    public function withReferralCount(int $referralCount): self
    {
        $self = clone $this;
        $self['referralCount'] = $referralCount;

        return $self;
    }

    /**
     * @param list<ParticipantReward|ParticipantRewardShape> $rewards
     */
    public function withRewards(array $rewards): self
    {
        $self = clone $this;
        $self['rewards'] = $rewards;

        return $self;
    }

    /**
     * The unique share URL of the participant. Omitted for affiliate program participants who are not approved affiliates.
     */
    public function withShareURL(string $shareURL): self
    {
        $self = clone $this;
        $self['shareURL'] = $shareURL;

        return $self;
    }

    /**
     * Affiliate programs only. How the affiliate enrolled (`OPEN_ENROLLMENT`, `APPLICATION`, `PARTICIPANT_AUTH`, `INVITE`, `REST_API`, `CSV`, or `DASHBOARD`). `null` when not recorded.
     */
    public function withAffiliateEnrollmentSource(
        ?string $affiliateEnrollmentSource
    ): self {
        $self = clone $this;
        $self['affiliateEnrollmentSource'] = $affiliateEnrollmentSource;

        return $self;
    }

    /**
     * Affiliate programs only. The enrolled affiliate's status (`APPROVED`, `SUSPENDED`, or `BANNED`). `null` for participants who are not affiliates.
     */
    public function withAffiliateStatus(?string $affiliateStatus): self
    {
        $self = clone $this;
        $self['affiliateStatus'] = $affiliateStatus;

        return $self;
    }

    /**
     * @param list<array<string,mixed>> $allMatchingFraudsters
     */
    public function withAllMatchingFraudsters(
        array $allMatchingFraudsters
    ): self {
        $self = clone $this;
        $self['allMatchingFraudsters'] = $allMatchingFraudsters;

        return $self;
    }

    public function withCreatedAt(int $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    public function withFingerprint(?string $fingerprint): self
    {
        $self = clone $this;
        $self['fingerprint'] = $fingerprint;

        return $self;
    }

    public function withFirstName(?string $firstName): self
    {
        $self = clone $this;
        $self['firstName'] = $firstName;

        return $self;
    }

    public function withFraudReasonCode(string $fraudReasonCode): self
    {
        $self = clone $this;
        $self['fraudReasonCode'] = $fraudReasonCode;

        return $self;
    }

    /**
     * @param FraudRiskLevel|value-of<FraudRiskLevel> $fraudRiskLevel
     */
    public function withFraudRiskLevel(
        FraudRiskLevel|string $fraudRiskLevel
    ): self {
        $self = clone $this;
        $self['fraudRiskLevel'] = $fraudRiskLevel;

        return $self;
    }

    public function withImpressionCount(int $impressionCount): self
    {
        $self = clone $this;
        $self['impressionCount'] = $impressionCount;

        return $self;
    }

    public function withInviteCount(int $inviteCount): self
    {
        $self = clone $this;
        $self['inviteCount'] = $inviteCount;

        return $self;
    }

    public function withIPAddress(?string $ipAddress): self
    {
        $self = clone $this;
        $self['ipAddress'] = $ipAddress;

        return $self;
    }

    /**
     * Affiliate programs only. Whether this participant is an enrolled affiliate. A referred customer who has not joined the program is `false`.
     */
    public function withIsAffiliate(bool $isAffiliate): self
    {
        $self = clone $this;
        $self['isAffiliate'] = $isAffiliate;

        return $self;
    }

    public function withIsNew(bool $isNew): self
    {
        $self = clone $this;
        $self['isNew'] = $isNew;

        return $self;
    }

    public function withIsWinner(bool $isWinner): self
    {
        $self = clone $this;
        $self['isWinner'] = $isWinner;

        return $self;
    }

    /**
     * The language of the participant's portal and program emails. The program's base language unless the participant (or you) picked another of the program's languages.
     *
     * @param Language|value-of<Language> $language
     */
    public function withLanguage(Language|string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    public function withLastName(?string $lastName): self
    {
        $self = clone $this;
        $self['lastName'] = $lastName;

        return $self;
    }

    /**
     * The number of pending referrals the participant made that have not converted into successful referrals yet.
     */
    public function withLeadCount(int $leadCount): self
    {
        $self = clone $this;
        $self['leadCount'] = $leadCount;

        return $self;
    }

    /**
     * Shallow custom metadata object.
     *
     * @param array<string,mixed> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * App-install scoped mobile identifier used for anti-fraud matching when provided by native mobile apps. The official mobile SDKs generate this as a lowercase UUID. Not stored when strict GDPR/CCPA mode is enabled.
     */
    public function withMobileInstanceID(?string $mobileInstanceID): self
    {
        $self = clone $this;
        $self['mobileInstanceID'] = $mobileInstanceID;

        return $self;
    }

    /**
     * @param list<string> $monthlyReferrals
     */
    public function withMonthlyReferrals(array $monthlyReferrals): self
    {
        $self = clone $this;
        $self['monthlyReferrals'] = $monthlyReferrals;

        return $self;
    }

    public function withNotes(?string $notes): self
    {
        $self = clone $this;
        $self['notes'] = $notes;

        return $self;
    }

    /**
     * Payout-related actions the participant must complete before a payout can be released (e.g. configuring a payout destination or submitting a W-9/W-8 tax form). Always present; the requiredActions array is empty when no action is required.
     *
     * @param PayoutSettings|PayoutSettingsShape $payoutSettings
     */
    public function withPayoutSettings(
        PayoutSettings|array $payoutSettings
    ): self {
        $self = clone $this;
        $self['payoutSettings'] = $payoutSettings;

        return $self;
    }

    public function withPaypalEmailAddress(string $paypalEmailAddress): self
    {
        $self = clone $this;
        $self['paypalEmailAddress'] = $paypalEmailAddress;

        return $self;
    }

    public function withPrevMonthlyRank(int $prevMonthlyRank): self
    {
        $self = clone $this;
        $self['prevMonthlyRank'] = $prevMonthlyRank;

        return $self;
    }

    public function withPrevMonthlyReferralCount(
        int $prevMonthlyReferralCount
    ): self {
        $self = clone $this;
        $self['prevMonthlyReferralCount'] = $prevMonthlyReferralCount;

        return $self;
    }

    /**
     * When this referred signup counted as a lead for the referrer, in Unix milliseconds. Set only when the program's `referralTrigger` is `CUSTOM`. Lead-event Campaign Rewards and commissions use it.
     */
    public function withReferralLeadQualifiedAt(
        ?int $referralLeadQualifiedAt
    ): self {
        $self = clone $this;
        $self['referralLeadQualifiedAt'] = $referralLeadQualifiedAt;

        return $self;
    }

    /**
     * @param list<string> $referrals
     */
    public function withReferrals(array $referrals): self
    {
        $self = clone $this;
        $self['referrals'] = $referrals;

        return $self;
    }

    /**
     * @param ReferralSource|value-of<ReferralSource> $referralSource
     */
    public function withReferralSource(
        ReferralSource|string $referralSource
    ): self {
        $self = clone $this;
        $self['referralSource'] = $referralSource;

        return $self;
    }

    /**
     * @param ReferralStatus|value-of<ReferralStatus> $referralStatus
     */
    public function withReferralStatus(
        ReferralStatus|string $referralStatus
    ): self {
        $self = clone $this;
        $self['referralStatus'] = $referralStatus;

        return $self;
    }

    public function withReferredBy(string $referredBy): self
    {
        $self = clone $this;
        $self['referredBy'] = $referredBy;

        return $self;
    }

    /**
     * @param Referrer|ReferrerShape|null $referrer
     */
    public function withReferrer(Referrer|array|null $referrer): self
    {
        $self = clone $this;
        $self['referrer'] = $referrer;

        return $self;
    }

    /**
     * @param array<string,int> $shareCount
     */
    public function withShareCount(array $shareCount): self
    {
        $self = clone $this;
        $self['shareCount'] = $shareCount;

        return $self;
    }

    public function withUniqueImpressionCount(int $uniqueImpressionCount): self
    {
        $self = clone $this;
        $self['uniqueImpressionCount'] = $uniqueImpressionCount;

        return $self;
    }

    public function withUnreadCommissionsCount(
        int $unreadCommissionsCount
    ): self {
        $self = clone $this;
        $self['unreadCommissionsCount'] = $unreadCommissionsCount;

        return $self;
    }

    public function withUnreadPayoutsCount(int $unreadPayoutsCount): self
    {
        $self = clone $this;
        $self['unreadPayoutsCount'] = $unreadPayoutsCount;

        return $self;
    }

    public function withUnsubscribed(bool $unsubscribed): self
    {
        $self = clone $this;
        $self['unsubscribed'] = $unsubscribed;

        return $self;
    }

    /**
     * @param list<string> $vanityKeys
     */
    public function withVanityKeys(array $vanityKeys): self
    {
        $self = clone $this;
        $self['vanityKeys'] = $vanityKeys;

        return $self;
    }

    /**
     * The participant's group (`grp_…`), or `null` for Default. Their new referrals earn this group's rewards.
     */
    public function withGroupID(?string $groupID): self
    {
        $self = clone $this;
        $self['groupID'] = $groupID;

        return $self;
    }

    /**
     * How the participant got into their group. `null` when no group placement was ever made.
     *
     * @param RewardGroupSource|value-of<RewardGroupSource>|null $groupSource
     */
    public function withGroupSource(RewardGroupSource|string|null $groupSource): self
    {
        $self = clone $this;
        $self['groupSource'] = $groupSource;

        return $self;
    }
}
