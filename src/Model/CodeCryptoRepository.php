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

final class CodeCryptoRepository implements \JsonSerializable
{
    /**
     * @param int $installationId The GitHub App installation the repository is read through.
     * @param string $repo `owner/name`.
     * @param bool $enabled A repository that is off stays listed, keeps its last scan and is not rescanned.
     * @param int $leakedPrivateKeys Private keys committed to the repository, among the live assets. Each is recorded by type and place only.
     * @param CodeCryptoScan|null $lastScan The newest finished scan, which the counts are of. Null before the first.
     * @param string|null $scanRequestedAt Set between a scan being asked for and the scanner starting it.
     * @param string|null $lastError Why the last look at the repository, or its last scan, failed.
     */
    public function __construct(
        public readonly string $id,
        public readonly int $installationId,
        public readonly string $repo,
        public readonly bool $enabled,
        public readonly ?string $defaultBranch,
        public readonly CryptoAssetCounts $counts,
        public readonly int $dismissedCount,
        public readonly int $leakedPrivateKeys,
        public readonly ?CodeCryptoScan $lastScan,
        public readonly ?CodeCryptoScan $runningScan,
        public readonly ?string $scanRequestedAt,
        public readonly ?string $lastError,
        public readonly string $createdAt,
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
            id: Coerce::toString($data['id'] ?? null),
            installationId: Coerce::toInt($data['installationId'] ?? null),
            repo: Coerce::toString($data['repo'] ?? null),
            enabled: Coerce::toBool($data['enabled'] ?? null),
            defaultBranch: Coerce::toStringOrNull($data['defaultBranch'] ?? null),
            counts: CryptoAssetCounts::fromArray(Coerce::toArray($data['counts'] ?? null)),
            dismissedCount: Coerce::toInt($data['dismissedCount'] ?? null),
            leakedPrivateKeys: Coerce::toInt($data['leakedPrivateKeys'] ?? null),
            lastScan: Coerce::nullable($data['lastScan'] ?? null, static fn (mixed $value): CodeCryptoScan => CodeCryptoScan::fromArray(Coerce::toArray($value))),
            runningScan: Coerce::nullable($data['runningScan'] ?? null, static fn (mixed $value): CodeCryptoScan => CodeCryptoScan::fromArray(Coerce::toArray($value))),
            scanRequestedAt: Coerce::toStringOrNull($data['scanRequestedAt'] ?? null),
            lastError: Coerce::toStringOrNull($data['lastError'] ?? null),
            createdAt: Coerce::toString($data['createdAt'] ?? null),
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
            'id' => $this->id,
            'installationId' => $this->installationId,
            'repo' => $this->repo,
            'enabled' => $this->enabled,
            'defaultBranch' => $this->defaultBranch,
            'counts' => $this->counts->toArray(),
            'dismissedCount' => $this->dismissedCount,
            'leakedPrivateKeys' => $this->leakedPrivateKeys,
            'lastScan' => $this->lastScan?->toArray(),
            'runningScan' => $this->runningScan?->toArray(),
            'scanRequestedAt' => $this->scanRequestedAt,
            'lastError' => $this->lastError,
            'createdAt' => $this->createdAt,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
