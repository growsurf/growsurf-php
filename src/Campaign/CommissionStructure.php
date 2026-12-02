<?php

declare(strict_types=1);

namespace Growsurf\Campaign;

use Growsurf\Campaign\CommissionStructure\Duration;
use Growsurf\Campaign\CommissionStructure\Event;
use Growsurf\Campaign\CommissionStructure\IntroDuration;
use Growsurf\Campaign\CommissionStructure\Type;
use Growsurf\Core\Attributes\Optional;
use Growsurf\Core\Concerns\SdkModel;
use Growsurf\Core\Contracts\BaseModel;

/**
 * @phpstan-type CommissionStructureShape = array{
 *   amount?: int|null,
 *   amountISO?: string|null,
 *   approvalRequired?: bool|null,
 *   duration?: Duration|value-of<Duration>|null,
 *   durationInMonths?: int|null,
 *   event?: Event|value-of<Event>|null,
 *   hasIntro?: bool|null,
 *   hasMaxAmount?: bool|null,
 *   holdDuration?: int|null,
 *   introAmount?: int|null,
 *   introAmountISO?: string|null,
 *   introDuration?: IntroDuration|value-of<IntroDuration>|null,
 *   introDurationInMonths?: int|null,
 *   introPercent?: float|null,
 *   introType?: string|null,
 *   maxAmount?: int|null,
 *   maxAmountISO?: string|null,
 *   minPaidReferrals?: int|null,
 *   percent?: float|null,
 *   type?: null|Type|value-of<Type>,
 * }
 */
final class CommissionStructure implements BaseModel
{
    /** @use SdkModel<CommissionStructureShape> */
    use SdkModel;

    /**
     * Fixed commission amount in the currency's smallest denomination, used when
     * `type` is `FIXED`. The maximum is `100000000` (1,000,000.00) for USD, EUR,
     * and GBP. `null` for percentage-based commissions.
     */
    #[Optional(nullable: true)]
    public ?int $amount;

    #[Optional(nullable: true)]
    public ?string $amountISO;

    #[Optional(nullable: true)]
    public ?bool $approvalRequired;

    /**
     * How long commissions continue to be earned for a referred customer:
     * `FOREVER`, `REPEATING`, or `ONCE`. Only applies when `event` is `SALE`.
     * `null` for `CLICK` and `LEAD` commissions, which pay once per event.
     *
     * @var value-of<Duration>|null $duration
     */
    #[Optional(enum: Duration::class, nullable: true)]
    public ?string $duration;

    #[Optional(nullable: true)]
    public ?int $durationInMonths;

    /**
     * The event that generates a commission. `CLICK` and `LEAD` require `FIXED`
     * with a positive `amount`; `amountISO` defaults to the program currency when
     * omitted. `SALE` supports `FIXED` or `PERCENT`. Missing legacy values read as
     * `SALE`.
     *
     * @var value-of<Event>|null $event
     */
    #[Optional(enum: Event::class, nullable: true)]
    public ?string $event;

    #[Optional(nullable: true)]
    public ?bool $hasIntro;

    #[Optional(nullable: true)]
    public ?bool $hasMaxAmount;

    #[Optional(nullable: true)]
    public ?int $holdDuration;

    #[Optional(nullable: true)]
    public ?int $introAmount;

    #[Optional(nullable: true)]
    public ?string $introAmountISO;

    /**
     * How long the introductory rate applies: `REPEATING` or `ONCE`.
     *
     * @var value-of<IntroDuration>|null $introDuration
     */
    #[Optional(enum: IntroDuration::class, nullable: true)]
    public ?string $introDuration;

    #[Optional(nullable: true)]
    public ?int $introDurationInMonths;

    #[Optional(nullable: true)]
    public ?float $introPercent;

    #[Optional(nullable: true)]
    public ?string $introType;

    #[Optional(nullable: true)]
    public ?int $maxAmount;

    #[Optional(nullable: true)]
    public ?string $maxAmountISO;

    #[Optional(nullable: true)]
    public ?int $minPaidReferrals;

    #[Optional(nullable: true)]
    public ?float $percent;

    /** @var value-of<Type>|null $type */
    #[Optional(enum: Type::class, nullable: true)]
    public ?string $type;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Duration|value-of<Duration>|null $duration
     * @param Event|value-of<Event>|null $event
     * @param IntroDuration|value-of<IntroDuration>|null $introDuration
     * @param Type|value-of<Type>|null  $type
     */
    public static function with(
        ?int $amount = null,
        ?string $amountISO = null,
        ?bool $approvalRequired = null,
        Duration|string|null $duration = null,
        ?int $durationInMonths = null,
        Event|string|null $event = null,
        ?bool $hasIntro = null,
        ?bool $hasMaxAmount = null,
        ?int $holdDuration = null,
        ?int $introAmount = null,
        ?string $introAmountISO = null,
        IntroDuration|string|null $introDuration = null,
        ?int $introDurationInMonths = null,
        ?float $introPercent = null,
        ?string $introType = null,
        ?int $maxAmount = null,
        ?string $maxAmountISO = null,
        ?int $minPaidReferrals = null,
        ?float $percent = null,
        Type|string|null $type = null,
    ): self {
        $self = new self;

        null !== $amount && $self['amount'] = $amount;
        null !== $amountISO && $self['amountISO'] = $amountISO;
        null !== $approvalRequired && $self['approvalRequired'] = $approvalRequired;
        null !== $duration && $self['duration'] = $duration;
        null !== $durationInMonths && $self['durationInMonths'] = $durationInMonths;
        null !== $event && $self['event'] = $event;
        null !== $hasIntro && $self['hasIntro'] = $hasIntro;
        null !== $hasMaxAmount && $self['hasMaxAmount'] = $hasMaxAmount;
        null !== $holdDuration && $self['holdDuration'] = $holdDuration;
        null !== $introAmount && $self['introAmount'] = $introAmount;
        null !== $introAmountISO && $self['introAmountISO'] = $introAmountISO;
        null !== $introDuration && $self['introDuration'] = $introDuration;
        null !== $introDurationInMonths && $self['introDurationInMonths'] = $introDurationInMonths;
        null !== $introPercent && $self['introPercent'] = $introPercent;
        null !== $introType && $self['introType'] = $introType;
        null !== $maxAmount && $self['maxAmount'] = $maxAmount;
        null !== $maxAmountISO && $self['maxAmountISO'] = $maxAmountISO;
        null !== $minPaidReferrals && $self['minPaidReferrals'] = $minPaidReferrals;
        null !== $percent && $self['percent'] = $percent;
        null !== $type && $self['type'] = $type;

        return $self;
    }

    /**
     * Fixed commission amount in the currency's smallest denomination, used when
     * `type` is `FIXED`. The maximum is `100000000` (1,000,000.00) for USD, EUR,
     * and GBP. `null` for percentage-based commissions.
     */
    public function withAmount(?int $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    public function withAmountISO(?string $amountISO): self
    {
        $self = clone $this;
        $self['amountISO'] = $amountISO;

        return $self;
    }

    public function withApprovalRequired(?bool $approvalRequired): self
    {
        $self = clone $this;
        $self['approvalRequired'] = $approvalRequired;

        return $self;
    }

    /** @param Duration|value-of<Duration>|null $duration */
    public function withDuration(Duration|string|null $duration): self
    {
        $self = clone $this;
        $self['duration'] = $duration;

        return $self;
    }

    public function withDurationInMonths(?int $durationInMonths): self
    {
        $self = clone $this;
        $self['durationInMonths'] = $durationInMonths;

        return $self;
    }

    /** @param Event|value-of<Event>|null $event */
    public function withEvent(Event|string|null $event): self
    {
        $self = clone $this;
        $self['event'] = $event;

        return $self;
    }

    public function withHasIntro(?bool $hasIntro): self
    {
        $self = clone $this;
        $self['hasIntro'] = $hasIntro;

        return $self;
    }

    public function withHasMaxAmount(?bool $hasMaxAmount): self
    {
        $self = clone $this;
        $self['hasMaxAmount'] = $hasMaxAmount;

        return $self;
    }

    public function withHoldDuration(?int $holdDuration): self
    {
        $self = clone $this;
        $self['holdDuration'] = $holdDuration;

        return $self;
    }

    public function withIntroAmount(?int $introAmount): self
    {
        $self = clone $this;
        $self['introAmount'] = $introAmount;

        return $self;
    }

    public function withIntroAmountISO(?string $introAmountISO): self
    {
        $self = clone $this;
        $self['introAmountISO'] = $introAmountISO;

        return $self;
    }

    /** @param IntroDuration|value-of<IntroDuration>|null $introDuration */
    public function withIntroDuration(IntroDuration|string|null $introDuration): self
    {
        $self = clone $this;
        $self['introDuration'] = $introDuration;

        return $self;
    }

    public function withIntroDurationInMonths(?int $introDurationInMonths): self
    {
        $self = clone $this;
        $self['introDurationInMonths'] = $introDurationInMonths;

        return $self;
    }

    public function withIntroPercent(?float $introPercent): self
    {
        $self = clone $this;
        $self['introPercent'] = $introPercent;

        return $self;
    }

    public function withIntroType(?string $introType): self
    {
        $self = clone $this;
        $self['introType'] = $introType;

        return $self;
    }

    public function withMaxAmount(?int $maxAmount): self
    {
        $self = clone $this;
        $self['maxAmount'] = $maxAmount;

        return $self;
    }

    public function withMaxAmountISO(?string $maxAmountISO): self
    {
        $self = clone $this;
        $self['maxAmountISO'] = $maxAmountISO;

        return $self;
    }

    public function withMinPaidReferrals(?int $minPaidReferrals): self
    {
        $self = clone $this;
        $self['minPaidReferrals'] = $minPaidReferrals;

        return $self;
    }

    public function withPercent(?float $percent): self
    {
        $self = clone $this;
        $self['percent'] = $percent;

        return $self;
    }

    /**
     * @param Type|value-of<Type>|null $type
     */
    public function withType(Type|string|null $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
