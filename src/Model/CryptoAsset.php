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

final class CryptoAsset implements \JsonSerializable
{
    /**
     * @param string $key The asset's stable identity, which a dismissal is recorded against. Made of where the asset is and the algorithm it uses, so a key rotated to another algorithm is a new asset.
     * @param string $label The algorithm with what sizes it.
     * @param CryptoInventorySource::* $source
     * @param array{kind: 'resource', pluginId: string, accountId: string, resourceTypeId: string, resourceId: string, field?: string, displayName?: string}|array{kind: 'endpoint', host: string, port: int, protocol: 'tls'|'ssh'}|array{kind: 'held-key', store: string, id: string, label?: string} $location
     * @param 'key-exchange'|'encryption'|'signature'|'certificate'|'stored-key'|'ssh-host-key'|'ssh-user-key'|'library' $usage
     * @param QuantumStatus::* $status
     * @param 'confirmed'|'likely'|'possible' $confidence
     * @param string $ruleId What produced the asset.
     * @param array<string, string|float|bool|null> $detail What the source knows beyond the common fields: the provider's own word for a policy (`value`), the groups it offers (`list`), a fingerprint, a `note`. Scalars only, and never a key, a certificate or a secret.
     * @param int|null $keySize Key size in bits.
     */
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly string $source,
        public readonly array $location,
        public readonly string $algorithm,
        public readonly string $usage,
        public readonly string $status,
        public readonly float $priority,
        public readonly string $confidence,
        public readonly string $ruleId,
        public readonly array $detail,
        public readonly ?int $keySize = null,
        public readonly ?string $curve = null,
        public readonly ?CryptoDismissal $dismissal = null,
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
            key: Coerce::toString($data['key'] ?? null),
            label: Coerce::toString($data['label'] ?? null),
            source: Coerce::toString($data['source'] ?? null),
            location: $data['location'] ?? null,
            algorithm: Coerce::toString($data['algorithm'] ?? null),
            usage: Coerce::toString($data['usage'] ?? null),
            status: Coerce::toString($data['status'] ?? null),
            priority: Coerce::toFloat($data['priority'] ?? null),
            confidence: Coerce::toString($data['confidence'] ?? null),
            ruleId: Coerce::toString($data['ruleId'] ?? null),
            detail: Coerce::toArray($data['detail'] ?? null),
            keySize: Coerce::toIntOrNull($data['keySize'] ?? null),
            curve: Coerce::toStringOrNull($data['curve'] ?? null),
            dismissal: Coerce::nullable($data['dismissal'] ?? null, static fn (mixed $value): CryptoDismissal => CryptoDismissal::fromArray(Coerce::toArray($value))),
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
            'key' => $this->key,
            'label' => $this->label,
            'source' => $this->source,
            'location' => $this->location,
            'algorithm' => $this->algorithm,
            'usage' => $this->usage,
            'status' => $this->status,
            'priority' => $this->priority,
            'confidence' => $this->confidence,
            'ruleId' => $this->ruleId,
            'detail' => $this->detail,
        ];
        if ($this->keySize !== null) {
            $payload['keySize'] = $this->keySize;
        }
        if ($this->curve !== null) {
            $payload['curve'] = $this->curve;
        }
        if ($this->dismissal !== null) {
            $payload['dismissal'] = $this->dismissal->toArray();
        }

        return $payload;
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
