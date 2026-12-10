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

final class OrgHostingSettings implements \JsonSerializable
{
    /** @param list<OrgHostingComponentPrice> $pricing */
    public function __construct(
        public readonly string $organizationId,
        public readonly OrgHostingLimits $limits,
        public readonly string $previewDomain,
        public readonly string $registryHost,
        public readonly array $pricing,
        public readonly ?string $updatedAt,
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
            organizationId: Coerce::toString($data['organizationId'] ?? null),
            limits: OrgHostingLimits::fromArray(Coerce::toArray($data['limits'] ?? null)),
            previewDomain: Coerce::toString($data['previewDomain'] ?? null),
            registryHost: Coerce::toString($data['registryHost'] ?? null),
            pricing: Coerce::mapList($data['pricing'] ?? null, static fn (mixed $item): OrgHostingComponentPrice => OrgHostingComponentPrice::fromArray(Coerce::toArray($item))),
            updatedAt: Coerce::toStringOrNull($data['updatedAt'] ?? null),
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
            'organizationId' => $this->organizationId,
            'limits' => $this->limits->toArray(),
            'previewDomain' => $this->previewDomain,
            'registryHost' => $this->registryHost,
            'pricing' => array_map(static fn (OrgHostingComponentPrice $item): array => $item->toArray(), $this->pricing),
            'updatedAt' => $this->updatedAt,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
