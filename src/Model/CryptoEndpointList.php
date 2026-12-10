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

final class CryptoEndpointList implements \JsonSerializable
{
    /**
     * @param list<CryptoEndpoint> $endpoints
     * @param array{manualPerOrganization: int, discoveredPerOrganization: int, probeIntervalHours: int, probeNowCooldownSeconds: int} $limits
     */
    public function __construct(
        public readonly array $endpoints,
        public readonly bool $probingEnabled,
        public readonly int $discoveredOmitted,
        public readonly array $limits,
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
            endpoints: Coerce::mapList($data['endpoints'] ?? null, static fn (mixed $item): CryptoEndpoint => CryptoEndpoint::fromArray(Coerce::toArray($item))),
            probingEnabled: Coerce::toBool($data['probingEnabled'] ?? null),
            discoveredOmitted: Coerce::toInt($data['discoveredOmitted'] ?? null),
            limits: Coerce::toArray($data['limits'] ?? null),
        );
    }

    /**
     * The wire representation, ready for `json_encode`.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'endpoints' => array_map(static fn (CryptoEndpoint $item): array => $item->toArray(), $this->endpoints),
            'probingEnabled' => $this->probingEnabled,
            'discoveredOmitted' => $this->discoveredOmitted,
            'limits' => $this->limits,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
