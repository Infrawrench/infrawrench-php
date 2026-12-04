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

final class CodeCryptoRepositoryList implements \JsonSerializable
{
    /**
     * @param bool $appConfigured Whether this server has a GitHub App. Without one nothing is scanned.
     * @param list<CodeCryptoRepository> $repositories
     * @param array{maxRepositories: int, scanNowCooldownSeconds: int} $limits
     */
    public function __construct(
        public readonly bool $appConfigured,
        public readonly array $repositories,
        public readonly array $limits,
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
            appConfigured: Coerce::toBool($data['appConfigured'] ?? null),
            repositories: Coerce::mapList($data['repositories'] ?? null, static fn (mixed $item): CodeCryptoRepository => CodeCryptoRepository::fromArray(Coerce::toArray($item))),
            limits: Coerce::toArray($data['limits'] ?? null),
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
            'appConfigured' => $this->appConfigured,
            'repositories' => array_map(static fn (CodeCryptoRepository $item): array => $item->toArray(), $this->repositories),
            'limits' => $this->limits,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
