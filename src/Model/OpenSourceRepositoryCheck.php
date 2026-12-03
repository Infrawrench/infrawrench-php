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

final class OpenSourceRepositoryCheck implements \JsonSerializable
{
    /**
     * @param int|null $contributors Null when not counted: it was already short of stars, it went away mid-check, or its list is too large to count.
     * @param bool $contributorListTooLarge GitHub refused to list the contributors because the history is too large. Clears the contributor bar.
     * @param string|null $license The SPDX identifier GitHub detected; `NOASSERTION` for one it could not name.
     * @param list<OpenSourceShortfall::*> $shortfalls Every bar it missed. Empty when it qualifies.
     */
    public function __construct(
        public readonly string $fullName,
        public readonly int $stars,
        public readonly ?int $contributors,
        public readonly bool $contributorListTooLarge,
        public readonly ?string $license,
        public readonly ?string $pushedAt,
        public readonly array $shortfalls,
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
            fullName: Coerce::toString($data['fullName'] ?? null),
            stars: Coerce::toInt($data['stars'] ?? null),
            contributors: Coerce::toIntOrNull($data['contributors'] ?? null),
            contributorListTooLarge: Coerce::toBool($data['contributorListTooLarge'] ?? null),
            license: Coerce::toStringOrNull($data['license'] ?? null),
            pushedAt: Coerce::toStringOrNull($data['pushedAt'] ?? null),
            shortfalls: Coerce::mapList($data['shortfalls'] ?? null, static fn (mixed $item): string => Coerce::toString($item)),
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
            'fullName' => $this->fullName,
            'stars' => $this->stars,
            'contributors' => $this->contributors,
            'contributorListTooLarge' => $this->contributorListTooLarge,
            'license' => $this->license,
            'pushedAt' => $this->pushedAt,
            'shortfalls' => $this->shortfalls,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
