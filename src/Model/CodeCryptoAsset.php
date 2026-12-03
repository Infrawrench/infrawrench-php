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

final class CodeCryptoAsset implements \JsonSerializable
{
    /**
     * @param string $key The asset's stable identity, which a dismissal is recorded against: the file, the rule, the algorithm and the matched call, not the line, so code moving above it leaves it the same asset.
     * @param 'static' $source Found by static analysis. A model's assessment is never mixed in.
     * @param string $url The file at that commit on GitHub, at the line.
     * @param array{kind: 'file', path: string, line: int, column: int} $location
     * @param 'key-exchange'|'encryption'|'signature'|'certificate'|'stored-key'|'ssh-host-key'|'ssh-user-key'|'library' $usage
     * @param QuantumStatus::* $status
     * @param 'confirmed'|'likely'|'possible' $confidence
     * @param string $ruleId The scanner rule that matched.
     * @param array<string, string|float|bool|null> $detail What the scanner knows beyond the common fields: the matched call (`match`, at most 200 characters), the language, `leakedPrivateKey` for a committed private key. Never a key and never more of the file than the match.
     */
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly string $source,
        public readonly string $repositoryId,
        public readonly string $repo,
        public readonly string $commitSha,
        public readonly string $url,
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
            repositoryId: Coerce::toString($data['repositoryId'] ?? null),
            repo: Coerce::toString($data['repo'] ?? null),
            commitSha: Coerce::toString($data['commitSha'] ?? null),
            url: Coerce::toString($data['url'] ?? null),
            location: Coerce::toArray($data['location'] ?? null),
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
            'repositoryId' => $this->repositoryId,
            'repo' => $this->repo,
            'commitSha' => $this->commitSha,
            'url' => $this->url,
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
