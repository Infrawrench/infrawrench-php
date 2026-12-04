<?php

/*
 * infrawrench/sdk v1.139.0 | MIT | Copyright (c) 2026 Infrawrench Services, Inc.
 * https://github.com/Infrawrench/Infrawrench
 *
 * Generated from the Infrawrench API OpenAPI 3.1 spec (API version 1.139.0).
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

final class CryptoSummary implements \JsonSerializable
{
    /**
     * @param array{total: int, byStatus: array{vulnerable: int, unknown: int, hybrid: int, pq: int, unreachable: int, not-probed: int}, discoveredOmitted: int} $endpoints
     */
    public function __construct(
        public readonly CryptoInventoryCounts $counts,
        public readonly int $dismissedCount,
        public readonly array $endpoints,
        public readonly bool $probingEnabled,
        public readonly CryptoTimeline $timeline,
        public readonly string $generatedAt,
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
            counts: CryptoInventoryCounts::fromArray(Coerce::toArray($data['counts'] ?? null)),
            dismissedCount: Coerce::toInt($data['dismissedCount'] ?? null),
            endpoints: Coerce::toArray($data['endpoints'] ?? null),
            probingEnabled: Coerce::toBool($data['probingEnabled'] ?? null),
            timeline: CryptoTimeline::fromArray(Coerce::toArray($data['timeline'] ?? null)),
            generatedAt: Coerce::toString($data['generatedAt'] ?? null),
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
            'counts' => $this->counts->toArray(),
            'dismissedCount' => $this->dismissedCount,
            'endpoints' => $this->endpoints,
            'probingEnabled' => $this->probingEnabled,
            'timeline' => $this->timeline->toArray(),
            'generatedAt' => $this->generatedAt,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
