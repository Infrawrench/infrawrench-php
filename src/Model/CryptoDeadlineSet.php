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

final class CryptoDeadlineSet implements \JsonSerializable
{
    /**
     * @param array{name: string, title: string, published: string, url: string} $source
     * @param string $scope Who the dates bind.
     * @param list<array{date: string, action: string}> $milestones
     */
    public function __construct(
        public readonly array $source,
        public readonly string $scope,
        public readonly array $milestones,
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
            source: Coerce::toArray($data['source'] ?? null),
            scope: Coerce::toString($data['scope'] ?? null),
            milestones: Coerce::mapList($data['milestones'] ?? null, static fn (mixed $item): array => Coerce::toArray($item)),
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
            'source' => $this->source,
            'scope' => $this->scope,
            'milestones' => $this->milestones,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
