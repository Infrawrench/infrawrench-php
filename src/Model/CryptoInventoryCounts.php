<?php

/*
 * infrawrench/sdk v1.138.0 | MIT | Copyright (c) 2026 Infrawrench Services, Inc.
 * https://github.com/Infrawrench/Infrawrench
 *
 * Generated from the Infrawrench API OpenAPI 3.1 spec (API version 1.138.0).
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

final class CryptoInventoryCounts implements \JsonSerializable
{
    /**
     * @param array{vulnerable: int, hybrid: int, pq: int, not-affected: int, unknown: int} $byStatus
     * @param array{1: int, 2: int, 3: int, 4: int} $byPriority
     * @param array{infrastructure: int, endpoint: int, held-key: int} $bySource
     */
    public function __construct(
        public readonly int $total,
        public readonly array $byStatus,
        public readonly array $byPriority,
        public readonly array $bySource,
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
            total: Coerce::toInt($data['total'] ?? null),
            byStatus: Coerce::toArray($data['byStatus'] ?? null),
            byPriority: Coerce::toArray($data['byPriority'] ?? null),
            bySource: Coerce::toArray($data['bySource'] ?? null),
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
            'total' => $this->total,
            'byStatus' => $this->byStatus,
            'byPriority' => $this->byPriority,
            'bySource' => $this->bySource,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
