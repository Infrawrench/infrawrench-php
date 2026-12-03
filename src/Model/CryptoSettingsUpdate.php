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

final class CryptoSettingsUpdate implements \JsonSerializable
{
    /**
     * @param 'note'|'should-fix'|'must-fix'|null $defaultNewClassicalSeverity How severe RSA or elliptic-curve cryptography a change introduces is in a review, unless a repository says otherwise.
     */
    public function __construct(
        public readonly ?bool $probingEnabled = null,
        public readonly ?string $defaultNewClassicalSeverity = null,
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
            probingEnabled: Coerce::toBoolOrNull($data['probingEnabled'] ?? null),
            defaultNewClassicalSeverity: Coerce::toStringOrNull($data['defaultNewClassicalSeverity'] ?? null),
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
        if ($this->probingEnabled !== null) {
            $payload['probingEnabled'] = $this->probingEnabled;
        }
        if ($this->defaultNewClassicalSeverity !== null) {
            $payload['defaultNewClassicalSeverity'] = $this->defaultNewClassicalSeverity;
        }

        return $payload;
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
