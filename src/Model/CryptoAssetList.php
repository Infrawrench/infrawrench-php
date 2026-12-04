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

final class CryptoAssetList implements \JsonSerializable
{
    /**
     * @param list<CryptoAsset> $assets Most urgent first: priority, then status, then location. At most `limit`.
     * @param int $totalCount How many assets match the filters, before `limit`.
     */
    public function __construct(
        public readonly array $assets,
        public readonly int $totalCount,
        public readonly CryptoInventoryCounts $counts,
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
            assets: Coerce::mapList($data['assets'] ?? null, static fn (mixed $item): CryptoAsset => CryptoAsset::fromArray(Coerce::toArray($item))),
            totalCount: Coerce::toInt($data['totalCount'] ?? null),
            counts: CryptoInventoryCounts::fromArray(Coerce::toArray($data['counts'] ?? null)),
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
            'assets' => array_map(static fn (CryptoAsset $item): array => $item->toArray(), $this->assets),
            'totalCount' => $this->totalCount,
            'counts' => $this->counts->toArray(),
            'generatedAt' => $this->generatedAt,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
