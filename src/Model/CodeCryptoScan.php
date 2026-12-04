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

final class CodeCryptoScan implements \JsonSerializable
{
    /**
     * @param string $commitSha The commit that was scanned.
     * @param string $scannerVersion The scanner's version. A repository is scanned again when it changes.
     * @param 'running'|'done'|'failed' $status
     * @param 'push'|'manual' $trigger `push`: the default branch moved or the scanner changed. `manual`: somebody asked.
     * @param list<string> $capsHit The caps the scan ran into, so a capped scan never reads as a complete one: `file-count`, `file-size`, `total-bytes`, `assets-per-file`, `tree` (GitHub truncated the tree listing) and `assets` (more were found than a scan keeps). Empty when the scan read everything.
     * @param array<string, int> $skippedCounts Every file left out, by reason: `unsupported`, `excluded-directory`, `lockfile`, `too-large`, `binary`, `generated`, `asset-cap`, `file-cap`, `total-bytes-cap`, `unread`.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $commitSha,
        public readonly string $branch,
        public readonly string $scannerVersion,
        public readonly string $status,
        public readonly string $trigger,
        public readonly int $filesScanned,
        public readonly int $assetsCount,
        public readonly array $capsHit,
        public readonly array $skippedCounts,
        public readonly ?string $error,
        public readonly string $startedAt,
        public readonly ?string $finishedAt,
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
            commitSha: Coerce::toString($data['commitSha'] ?? null),
            branch: Coerce::toString($data['branch'] ?? null),
            scannerVersion: Coerce::toString($data['scannerVersion'] ?? null),
            status: Coerce::toString($data['status'] ?? null),
            trigger: Coerce::toString($data['trigger'] ?? null),
            filesScanned: Coerce::toInt($data['filesScanned'] ?? null),
            assetsCount: Coerce::toInt($data['assetsCount'] ?? null),
            capsHit: Coerce::mapList($data['capsHit'] ?? null, static fn (mixed $item): string => Coerce::toString($item)),
            skippedCounts: Coerce::mapValues($data['skippedCounts'] ?? null, static fn (mixed $item): int => Coerce::toInt($item)),
            error: Coerce::toStringOrNull($data['error'] ?? null),
            startedAt: Coerce::toString($data['startedAt'] ?? null),
            finishedAt: Coerce::toStringOrNull($data['finishedAt'] ?? null),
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
            'commitSha' => $this->commitSha,
            'branch' => $this->branch,
            'scannerVersion' => $this->scannerVersion,
            'status' => $this->status,
            'trigger' => $this->trigger,
            'filesScanned' => $this->filesScanned,
            'assetsCount' => $this->assetsCount,
            'capsHit' => $this->capsHit,
            'skippedCounts' => $this->skippedCounts,
            'error' => $this->error,
            'startedAt' => $this->startedAt,
            'finishedAt' => $this->finishedAt,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
