<?php

declare(strict_types=1);

namespace Growsurf\Campaign\Participant;

use Growsurf\Campaign\Language;
use Growsurf\Campaign\Participant\ParticipantAddParams\ReferralStatus;
use Growsurf\Core\Attributes\Optional;
use Growsurf\Core\Attributes\Required;
use Growsurf\Core\Concerns\SdkModel;
use Growsurf\Core\Concerns\SdkParams;
use Growsurf\Core\Contracts\BaseModel;

/**
 * Adds a new participant to the program. If the email already exists, the existing participant is returned unchanged. One exception: if that participant claimed an offer in the Claim Offer Popup and the signup is not complete yet, this call completes the signup with the original referrer and saves any non-blank `firstName`, `lastName`, and `metadata` you send. For affiliate programs, set `isAffiliate` to `true` to enroll a new participant as an approved affiliate or `false` to create a non-affiliate. If you omit `isAffiliate`, a valid `referredBy` creates a referred non-affiliate; without a valid referrer, the new participant is enrolled as an approved affiliate. You can send a valid `referredBy` with `isAffiliate: true` to keep the referral attribution and enroll the participant as an affiliate. A new participant with a valid `referredBy` counts as a referred signup. When the program's `referralTrigger` is `CUSTOM`, that signup can earn Lead-event rewards and commissions for the referrer, the same as a signup through the public client or mobile flow.
 *
 * @see Growsurf\Services\Campaign\ParticipantService::add()
 *
 * @phpstan-type ParticipantAddParamsShape = array{
 *   email: string,
 *   fingerprint?: string,
 *   firstName?: string,
 *   groupID?: string|null,
 *   ipAddress?: string,
 *   isAffiliate?: bool,
 *   language?: \Growsurf\Campaign\Language|value-of<\Growsurf\Campaign\Language>,
 *   lastName?: string,
 *   metadata?: array<string,mixed>,
 *   mobileInstanceID?: string,
 *   referralStatus?: \Growsurf\Campaign\Participant\ParticipantAddParams\ReferralStatus|value-of<\Growsurf\Campaign\Participant\ParticipantAddParams\ReferralStatus>,
 *   referredAt?: int|null,
 *   referredBy?: string,
 *   usState?: string|null,
 * }
 */
final class ParticipantAddParams implements BaseModel
{
    /** @use SdkModel<ParticipantAddParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $email;

    #[Optional]
    public ?string $fingerprint;

    #[Optional]
    public ?string $firstName;

    /**
     * Places the new participant in this group (`grp_…`), or in Default with `null`. This is a manual placement, so the groups' email and domain rules do not apply to them. Applied only when this request creates the participant; to move an existing participant, use Update participant. An ID that is not a group in this program returns `400` and adds no one.
     */
    #[Optional('groupId', nullable: true)]
    public ?string $groupID;

    #[Optional]
    public ?string $ipAddress;

    /**
     * Affiliate programs only. Controls affiliate enrollment for a new participant. `true` enrolls the participant with `affiliateStatus: APPROVED`; `false` creates a non-affiliate without `affiliateStatus`. Existing participants are returned unchanged.
     */
    #[Optional]
    public ?bool $isAffiliate;

    /**
     * The language of the participant's portal and program emails. Stored when it is one of the program's languages. A regional tag maps to its language (for example, `fr-BE` is stored as `fr`). Any other value is ignored and the program's base language applies. Applied only when this request creates the participant.
     *
     * @var value-of<Language>|null $language
     */
    #[Optional(enum: Language::class)]
    public ?string $language;

    #[Optional]
    public ?string $lastName;

    /**
     * Shallow custom metadata object.
     *
     * @var array<string,mixed>|null $metadata
     */
    #[Optional(map: 'mixed')]
    public ?array $metadata;

    /**
     * Optional app-install scoped identifier for native mobile anti-fraud. Recommended for mobile participant creation and mobile participant token flows. The official mobile SDKs generate this as a lowercase UUID.
     */
    #[Optional('mobileInstanceId')]
    public ?string $mobileInstanceID;

    /**
     * The referral credit status. Only meaningful when `referredBy` resolves to a referrer. When omitted, it is derived from the program's referral trigger (`CREDIT_AWARDED`, `CREDIT_PENDING`, or `CREDIT_EXPIRED`); left unset when no referrer resolves.
     *
     * @var value-of<ReferralStatus>|null $referralStatus
     */
    #[Optional(
        enum: ReferralStatus::class,
    )]
    public ?string $referralStatus;

    /**
     * When the participant was referred, in Unix milliseconds. Used only with a valid `referredBy`. If you omit `referralStatus`, GrowSurf compares this time with the program's referral credit window to set it. Defaults to the time of the request.
     */
    #[Optional(nullable: true)]
    public ?int $referredAt;

    /**
     * Referrer participant ID or email address.
     */
    #[Optional]
    public ?string $referredBy;

    /**
     * The US state the person is in, as a two-letter code such as `FL`. Omit it or send `null` when unknown. A signup is refused with `STATE_RESTRICTED` when this state, or the state of the signup's location, is listed in `compliance.blockedUsStates`. Any other value is rejected with `400`.
     */
    #[Optional(nullable: true)]
    public ?string $usState;

    /**
     * `new ParticipantAddParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ParticipantAddParams::with(email: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ParticipantAddParams)->withEmail(...)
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
     * @param array<string,mixed>|null $metadata
     * @param ReferralStatus|value-of<ReferralStatus>|null $referralStatus
     * @param Language|value-of<Language>|null $language
     * @param string|null $groupID `null` omits the field; call `withGroupID(null)` to send `null` and place the participant in Default
     */
    public static function with(
        string $email,
        ?string $fingerprint = null,
        ?string $firstName = null,
        ?string $ipAddress = null,
        ?bool $isAffiliate = null,
        ?string $lastName = null,
        ?array $metadata = null,
        ?string $mobileInstanceID = null,
        ReferralStatus|string|null $referralStatus = null,
        ?string $referredBy = null,
        Language|string|null $language = null,
        ?int $referredAt = null,
        ?string $groupID = null,
        ?string $usState = null,
    ): self {
        $self = new self;

        $self['email'] = $email;

        null !== $fingerprint && $self['fingerprint'] = $fingerprint;
        null !== $firstName && $self['firstName'] = $firstName;
        null !== $ipAddress && $self['ipAddress'] = $ipAddress;
        null !== $isAffiliate && $self['isAffiliate'] = $isAffiliate;
        null !== $language && $self['language'] = $language;
        null !== $lastName && $self['lastName'] = $lastName;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $mobileInstanceID && $self['mobileInstanceID'] = $mobileInstanceID;
        null !== $referralStatus && $self['referralStatus'] = $referralStatus;
        null !== $referredAt && $self['referredAt'] = $referredAt;
        null !== $referredBy && $self['referredBy'] = $referredBy;
        null !== $groupID && $self['groupID'] = $groupID;
        null !== $usState && $self['usState'] = $usState;

        return $self;
    }

    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    public function withFingerprint(string $fingerprint): self
    {
        $self = clone $this;
        $self['fingerprint'] = $fingerprint;

        return $self;
    }

    public function withFirstName(string $firstName): self
    {
        $self = clone $this;
        $self['firstName'] = $firstName;

        return $self;
    }

    public function withIPAddress(string $ipAddress): self
    {
        $self = clone $this;
        $self['ipAddress'] = $ipAddress;

        return $self;
    }

    /**
     * Affiliate programs only. Controls affiliate enrollment for a new participant. `true` enrolls the participant with `affiliateStatus: APPROVED`; `false` creates a non-affiliate without `affiliateStatus`. Existing participants are returned unchanged.
     */
    public function withIsAffiliate(bool $isAffiliate): self
    {
        $self = clone $this;
        $self['isAffiliate'] = $isAffiliate;

        return $self;
    }

    /**
     * The language of the participant's portal and program emails. Stored when it is one of the program's languages. A regional tag maps to its language (for example, `fr-BE` is stored as `fr`). Any other value is ignored and the program's base language applies. Applied only when this request creates the participant.
     *
     * @param Language|value-of<Language> $language
     */
    public function withLanguage(Language|string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    public function withLastName(string $lastName): self
    {
        $self = clone $this;
        $self['lastName'] = $lastName;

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
     * Optional app-install scoped identifier for native mobile anti-fraud. Recommended for mobile participant creation and mobile participant token flows. The official mobile SDKs generate this as a lowercase UUID.
     */
    public function withMobileInstanceID(string $mobileInstanceID): self
    {
        $self = clone $this;
        $self['mobileInstanceID'] = $mobileInstanceID;

        return $self;
    }

    /**
     * The referral credit status. Only meaningful when `referredBy` resolves to a referrer. When omitted, it is derived from the program's referral trigger (`CREDIT_AWARDED`, `CREDIT_PENDING`, or `CREDIT_EXPIRED`); left unset when no referrer resolves.
     *
     * @param ReferralStatus|value-of<ReferralStatus> $referralStatus
     */
    public function withReferralStatus(
        ReferralStatus|string $referralStatus,
    ): self {
        $self = clone $this;
        $self['referralStatus'] = $referralStatus;

        return $self;
    }

    /**
     * When the participant was referred, in Unix milliseconds. Used only with a valid `referredBy`. If you omit `referralStatus`, GrowSurf compares this time with the program's referral credit window to set it. Defaults to the time of the request.
     */
    public function withReferredAt(?int $referredAt): self
    {
        $self = clone $this;
        $self['referredAt'] = $referredAt;

        return $self;
    }

    /**
     * Referrer participant ID or email address.
     */
    public function withReferredBy(string $referredBy): self
    {
        $self = clone $this;
        $self['referredBy'] = $referredBy;

        return $self;
    }

    /**
     * Places the new participant in this group (`grp_…`), or in Default with `null`. This is a manual placement, so the groups' email and domain rules do not apply to them. Applied only when this request creates the participant; to move an existing participant, use Update participant. An ID that is not a group in this program returns `400` and adds no one.
     */
    public function withGroupID(?string $groupID): self
    {
        $self = clone $this;
        $self['groupID'] = $groupID;

        return $self;
    }

    /**
     * The US state the person is in, as a two-letter code such as `FL`. Omit it or send `null` when unknown. A signup is refused with `STATE_RESTRICTED` when this state, or the state of the signup's location, is listed in `compliance.blockedUsStates`. Any other value is rejected with `400`.
     */
    public function withUsState(?string $usState): self
    {
        $self = clone $this;
        $self['usState'] = $usState;

        return $self;
    }
}
