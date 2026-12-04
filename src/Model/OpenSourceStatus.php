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

final class OpenSourceStatus implements \JsonSerializable
{
    /**
     * @param OpenSourcePlan|null $program The organisation's plan, current or past; null when it never had one.
     * @param bool $githubAppConfigured Whether this server has a GitHub App to verify through.
     * @param list<array{installationId: int, login: string|null}> $githubOrganizations The GitHub organisations this organisation has connected the GitHub App to: what it can verify through. Personal accounts are left out.
     */
    public function __construct(
        public readonly OpenSourceCriteria $criteria,
        public readonly ?OpenSourcePlan $program,
        public readonly bool $githubAppConfigured,
        public readonly array $githubOrganizations,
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
            criteria: OpenSourceCriteria::fromArray(Coerce::toArray($data['criteria'] ?? null)),
            program: Coerce::nullable($data['program'] ?? null, static fn (mixed $value): OpenSourcePlan => OpenSourcePlan::fromArray(Coerce::toArray($value))),
            githubAppConfigured: Coerce::toBool($data['githubAppConfigured'] ?? null),
            githubOrganizations: Coerce::mapList($data['githubOrganizations'] ?? null, static fn (mixed $item): array => Coerce::toArray($item)),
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
            'criteria' => $this->criteria->toArray(),
            'program' => $this->program?->toArray(),
            'githubAppConfigured' => $this->githubAppConfigured,
            'githubOrganizations' => $this->githubOrganizations,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
