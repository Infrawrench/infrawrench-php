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

final class CryptoSettings implements \JsonSerializable
{
    /**
     * @param bool $probingEnabled Whether endpoints are probed at all, on schedule or by hand.
     * @param 'note'|'should-fix'|'must-fix' $defaultNewClassicalSeverity How severe RSA or elliptic-curve cryptography a change introduces is in a review, unless a repository says otherwise.
     */
    public function __construct(
        public readonly bool $probingEnabled,
        public readonly string $defaultNewClassicalSeverity,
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
            probingEnabled: Coerce::toBool($data['probingEnabled'] ?? null),
            defaultNewClassicalSeverity: Coerce::toString($data['defaultNewClassicalSeverity'] ?? null),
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
            'probingEnabled' => $this->probingEnabled,
            'defaultNewClassicalSeverity' => $this->defaultNewClassicalSeverity,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
