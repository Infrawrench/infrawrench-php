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

final class OpenSourcePlan implements \JsonSerializable
{
    /**
     * @param 'active'|'ending'|'ended' $status `active`; `ending` when the project no longer qualifies and the plan carries on until `endsAt`; `ended` once it has (or the organisation's own GitHub connection was dropped and the grace ran out). A newer server may add a value.
     * @param string $githubLogin The GitHub organisation the plan was verified through, as of the last check.
     * @param array{fullName: string, stars: int, contributors: int|null, license: string} $repository The repository that qualified it, as of the last check.
     * @param string $checkedAt When GitHub was last asked and answered.
     * @param string|null $endsAt When an `ending` plan ends, or when an `ended` one did.
     * @param string|null $endReason Why the project stopped qualifying, as a sentence. Null while active.
     */
    public function __construct(
        public readonly string $status,
        public readonly string $githubLogin,
        public readonly array $repository,
        public readonly string $verifiedAt,
        public readonly string $checkedAt,
        public readonly ?string $endsAt,
        public readonly ?string $endReason,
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
            status: Coerce::toString($data['status'] ?? null),
            githubLogin: Coerce::toString($data['githubLogin'] ?? null),
            repository: Coerce::toArray($data['repository'] ?? null),
            verifiedAt: Coerce::toString($data['verifiedAt'] ?? null),
            checkedAt: Coerce::toString($data['checkedAt'] ?? null),
            endsAt: Coerce::toStringOrNull($data['endsAt'] ?? null),
            endReason: Coerce::toStringOrNull($data['endReason'] ?? null),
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
            'status' => $this->status,
            'githubLogin' => $this->githubLogin,
            'repository' => $this->repository,
            'verifiedAt' => $this->verifiedAt,
            'checkedAt' => $this->checkedAt,
            'endsAt' => $this->endsAt,
            'endReason' => $this->endReason,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
