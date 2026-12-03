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

final class CryptoEndpointUpdate implements \JsonSerializable
{
    /**
     * @param string|null $host A hostname, `host:port`, or an `https://` URL (only its host and port are kept).
     * @param int|null $port Defaults to 443 for `tls` and 22 for `ssh`. A port in `host` wins.
     * @param 'tls'|'ssh'|null $protocol
     */
    public function __construct(
        public readonly ?string $host = null,
        public readonly ?int $port = null,
        public readonly ?string $protocol = null,
        public readonly ?bool $enabled = null,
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
            host: Coerce::toStringOrNull($data['host'] ?? null),
            port: Coerce::toIntOrNull($data['port'] ?? null),
            protocol: Coerce::toStringOrNull($data['protocol'] ?? null),
            enabled: Coerce::toBoolOrNull($data['enabled'] ?? null),
        );
    }

    /**
     * The wire representation, ready for `json_encode`.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $payload = [
        ];
        if ($this->host !== null) {
            $payload['host'] = $this->host;
        }
        if ($this->port !== null) {
            $payload['port'] = $this->port;
        }
        if ($this->protocol !== null) {
            $payload['protocol'] = $this->protocol;
        }
        if ($this->enabled !== null) {
            $payload['enabled'] = $this->enabled;
        }

        return $payload;
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
