<?php

/*
 * infrawrench/sdk v1.140.0 | MIT | Copyright (c) 2026 Infrawrench Services, Inc.
 * https://github.com/Infrawrench/Infrawrench
 *
 * Generated from the Infrawrench API OpenAPI 3.1 spec (API version 1.140.0).
 *
 * DO NOT EDIT. Regenerate with:
 *   pnpm --filter @infrawrench/web generate:sdk
 *
 * Internal routes are absent by construction: the generator consumes the same
 * published spec that /openapi.json serves, which drops every operation
 * marked x-internal.
 */

declare(strict_types=1);

namespace Infrawrench\Sdk\Model;

use Infrawrench\Sdk\Internal\Coerce;

final class BillingStatus implements \JsonSerializable
{
    /**
     * @param bool $complimentary Complimentary access: all paid perks, uncapped AI chat, never billed. Granted by the platform, or by a live open source plan (`openSource`).
     * @param array{status: 'active'|'ending'|'ended', githubLogin: string, endsAt: string|null}|null $openSource The organisation's open source plan while it is live (`active` or `ending`), else null. Absent from an older server.
     */
    public function __construct(
        public readonly bool $complimentary,
        public readonly ?Subscription $subscription,
        public readonly CapacityStatus $capacity,
        public readonly ?array $openSource = null,
    ) {
    }

    /**
     * Build one from a decoded JSON object.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            complimentary: Coerce::toBool($data['complimentary'] ?? null),
            subscription: Coerce::nullable($data['subscription'] ?? null, static fn (mixed $value): Subscription => Subscription::fromArray(Coerce::toArray($value))),
            capacity: CapacityStatus::fromArray(Coerce::toArray($data['capacity'] ?? null)),
            openSource: Coerce::toArrayOrNull($data['openSource'] ?? null),
        );
    }

    /**
     * The wire representation, ready for `json_encode`.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
            'complimentary' => $this->complimentary,
            'subscription' => $this->subscription?->toArray(),
            'capacity' => $this->capacity->toArray(),
        ];
        if ($this->openSource !== null) {
            $payload['openSource'] = $this->openSource;
        }

        return $payload;
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
