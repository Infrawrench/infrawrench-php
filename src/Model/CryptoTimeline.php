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

/** The published deadlines, each with the document it comes from. */
final class CryptoTimeline implements \JsonSerializable
{
    /**
     * @param array<string, mixed> $nist NIST IR 8547 (final, 27 October 2026): quantum-vulnerable public-key cryptography is deprecated after 2030 and disallowed after 2035, whatever the key size.
     */
    public function __construct(
        public readonly array $nist,
        public readonly CryptoDeadlineSet $usFederal,
        public readonly CryptoDeadlineSet $cnsa,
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
            nist: Coerce::toArray($data['nist'] ?? null),
            usFederal: CryptoDeadlineSet::fromArray(Coerce::toArray($data['usFederal'] ?? null)),
            cnsa: CryptoDeadlineSet::fromArray(Coerce::toArray($data['cnsa'] ?? null)),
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
            'nist' => $this->nist,
            'usFederal' => $this->usFederal->toArray(),
            'cnsa' => $this->cnsa->toArray(),
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
