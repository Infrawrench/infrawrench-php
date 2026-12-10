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

final class CryptoEndpointProbe implements \JsonSerializable
{
    /**
     * @param string|null $negotiatedGroup The key exchange group an ordinary handshake negotiated, when it could be read.
     * @param 'yes'|'no'|'unconfirmed'|null $hybridSupported Whether the server accepts a hybrid key exchange. `unconfirmed`: it answered with a classical group in a way that does not rule a hybrid out. Null when the probe could not test it.
     * @param array{algorithm: string, keySize: int|null, curve: string|null}|null $certificate The leaf certificate's public key. The certificate is not kept.
     * @param array{banner: string|null, kexAlgorithms: list<string>, hostKeyAlgorithms: list<string>}|null $ssh
     * @param string|null $errorClass Why the probe did not finish; null when it did.
     */
    public function __construct(
        public readonly string $checkedAt,
        public readonly ?string $tlsVersion,
        public readonly ?string $negotiatedGroup,
        public readonly ?string $hybridSupported,
        public readonly ?bool $pqOnlySupported,
        public readonly ?array $certificate,
        public readonly ?array $ssh,
        public readonly ?string $errorClass,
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
            checkedAt: Coerce::toString($data['checkedAt'] ?? null),
            tlsVersion: Coerce::toStringOrNull($data['tlsVersion'] ?? null),
            negotiatedGroup: Coerce::toStringOrNull($data['negotiatedGroup'] ?? null),
            hybridSupported: Coerce::toStringOrNull($data['hybridSupported'] ?? null),
            pqOnlySupported: Coerce::toBoolOrNull($data['pqOnlySupported'] ?? null),
            certificate: Coerce::toArrayOrNull($data['certificate'] ?? null),
            ssh: Coerce::toArrayOrNull($data['ssh'] ?? null),
            errorClass: Coerce::toStringOrNull($data['errorClass'] ?? null),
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
            'checkedAt' => $this->checkedAt,
            'tlsVersion' => $this->tlsVersion,
            'negotiatedGroup' => $this->negotiatedGroup,
            'hybridSupported' => $this->hybridSupported,
            'pqOnlySupported' => $this->pqOnlySupported,
            'certificate' => $this->certificate,
            'ssh' => $this->ssh,
            'errorClass' => $this->errorClass,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
