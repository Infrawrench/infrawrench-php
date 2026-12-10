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

final class OpenSourceVerification implements \JsonSerializable
{
    /**
     * @param OpenSourcePlan|null $program The plan, when `granted`; otherwise the organisation's earlier one, if any.
     * @param list<OpenSourceRepositoryCheck> $repositories The organisation's most-starred public repositories that are not forks or archived, the qualifying ones first, then the closest.
     */
    public function __construct(
        public readonly bool $granted,
        public readonly string $githubLogin,
        public readonly ?OpenSourcePlan $program,
        public readonly array $repositories,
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
            granted: Coerce::toBool($data['granted'] ?? null),
            githubLogin: Coerce::toString($data['githubLogin'] ?? null),
            program: Coerce::nullable($data['program'] ?? null, static fn (mixed $value): OpenSourcePlan => OpenSourcePlan::fromArray(Coerce::toArray($value))),
            repositories: Coerce::mapList($data['repositories'] ?? null, static fn (mixed $item): OpenSourceRepositoryCheck => OpenSourceRepositoryCheck::fromArray(Coerce::toArray($item))),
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
            'granted' => $this->granted,
            'githubLogin' => $this->githubLogin,
            'program' => $this->program?->toArray(),
            'repositories' => array_map(static fn (OpenSourceRepositoryCheck $item): array => $item->toArray(), $this->repositories),
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
