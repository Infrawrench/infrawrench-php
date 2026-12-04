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

/**
 * The cryptography section: RSA and elliptic-curve cryptography the pull request introduces, found
 * by static analysis of the changed files. Absent when the organization turned the section off,
 * and on checks made before it existed.
 */
final class PrCheckCryptoSection implements \JsonSerializable
{
    /**
     * @param 'note'|'should-fix'|'must-fix' $severity The organization's severity for newly introduced classical cryptography.
     * @param list<array<string, mixed>> $introduced Most severe first. Capped; `introducedCount` is not.
     * @param list<string> $capsHit Caps the section ran into: `changes`, `file-count`, `file-size`, `assets-per-file`, `findings`. Empty when every changed file the scanner has rules for was read.
     * @param array<string, int> $skippedCounts
     */
    public function __construct(
        public readonly string $severity,
        public readonly array $introduced,
        public readonly int $introducedCount,
        public readonly int $filesScanned,
        public readonly array $capsHit,
        public readonly array $skippedCounts,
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
            severity: Coerce::toString($data['severity'] ?? null),
            introduced: Coerce::mapList($data['introduced'] ?? null, static fn (mixed $item): array => Coerce::toArray($item)),
            introducedCount: Coerce::toInt($data['introducedCount'] ?? null),
            filesScanned: Coerce::toInt($data['filesScanned'] ?? null),
            capsHit: Coerce::mapList($data['capsHit'] ?? null, static fn (mixed $item): string => Coerce::toString($item)),
            skippedCounts: Coerce::mapValues($data['skippedCounts'] ?? null, static fn (mixed $item): int => Coerce::toInt($item)),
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
            'severity' => $this->severity,
            'introduced' => $this->introduced,
            'introducedCount' => $this->introducedCount,
            'filesScanned' => $this->filesScanned,
            'capsHit' => $this->capsHit,
            'skippedCounts' => $this->skippedCounts,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
