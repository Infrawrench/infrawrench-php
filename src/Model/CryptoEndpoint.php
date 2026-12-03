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

final class CryptoEndpoint implements \JsonSerializable
{
    /**
     * @param 'tls'|'ssh' $protocol
     * @param 'manual'|'discovered' $origin `manual`: added by hand. `discovered`: read from a synced resource, or an SSH host the organization already connects to.
     * @param bool $enabled A disabled endpoint is listed and never probed.
     * @param array{pluginId: string, accountId: string, resourceTypeId: string, resourceId: string, field: string, displayName: string, count: int}|null $resource
     * @param CryptoEndpointStatus::* $status
     */
    public function __construct(
        public readonly string $id,
        public readonly string $host,
        public readonly int $port,
        public readonly string $protocol,
        public readonly string $origin,
        public readonly bool $enabled,
        public readonly ?array $resource,
        public readonly string $createdAt,
        public readonly ?string $createdBy,
        public readonly string $status,
        public readonly ?CryptoEndpointProbe $latestProbe,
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
            host: Coerce::toString($data['host'] ?? null),
            port: Coerce::toInt($data['port'] ?? null),
            protocol: Coerce::toString($data['protocol'] ?? null),
            origin: Coerce::toString($data['origin'] ?? null),
            enabled: Coerce::toBool($data['enabled'] ?? null),
            resource: Coerce::toArrayOrNull($data['resource'] ?? null),
            createdAt: Coerce::toString($data['createdAt'] ?? null),
            createdBy: Coerce::toStringOrNull($data['createdBy'] ?? null),
            status: Coerce::toString($data['status'] ?? null),
            latestProbe: Coerce::nullable($data['latestProbe'] ?? null, static fn (mixed $value): CryptoEndpointProbe => CryptoEndpointProbe::fromArray(Coerce::toArray($value))),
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
            'host' => $this->host,
            'port' => $this->port,
            'protocol' => $this->protocol,
            'origin' => $this->origin,
            'enabled' => $this->enabled,
            'resource' => $this->resource,
            'createdAt' => $this->createdAt,
            'createdBy' => $this->createdBy,
            'status' => $this->status,
            'latestProbe' => $this->latestProbe?->toArray(),
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
