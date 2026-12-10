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

final class OrgHostingUsageSummary implements \JsonSerializable
{
    /** @param list<OrgHostingUsageLine> $lines */
    public function __construct(
        public readonly string $month,
        public readonly array $lines,
        public readonly float $totalEstimatedCostMicros,
        public readonly int $activeProjects,
        public readonly int $managedProjects,
        public readonly int $ejectedProjects,
        public readonly int $activePreviewBranches,
        public readonly int $customDomains,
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
            month: Coerce::toString($data['month'] ?? null),
            lines: Coerce::mapList($data['lines'] ?? null, static fn (mixed $item): OrgHostingUsageLine => OrgHostingUsageLine::fromArray(Coerce::toArray($item))),
            totalEstimatedCostMicros: Coerce::toFloat($data['totalEstimatedCostMicros'] ?? null),
            activeProjects: Coerce::toInt($data['activeProjects'] ?? null),
            managedProjects: Coerce::toInt($data['managedProjects'] ?? null),
            ejectedProjects: Coerce::toInt($data['ejectedProjects'] ?? null),
            activePreviewBranches: Coerce::toInt($data['activePreviewBranches'] ?? null),
            customDomains: Coerce::toInt($data['customDomains'] ?? null),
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
            'month' => $this->month,
            'lines' => array_map(static fn (OrgHostingUsageLine $item): array => $item->toArray(), $this->lines),
            'totalEstimatedCostMicros' => $this->totalEstimatedCostMicros,
            'activeProjects' => $this->activeProjects,
            'managedProjects' => $this->managedProjects,
            'ejectedProjects' => $this->ejectedProjects,
            'activePreviewBranches' => $this->activePreviewBranches,
            'customDomains' => $this->customDomains,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
