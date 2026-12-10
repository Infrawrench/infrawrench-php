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

final class OrgHostingLimits implements \JsonSerializable
{
    /**
     * @param 'aws-us-east-1'|'aws-us-east-2'|'aws-us-west-2'|'aws-eu-central-1'|'aws-ap-southeast-1' $neonRegion
     * @param 'us-east-1'|'us-east-2'|'us-west-2'|'eu-west-1'|'eu-central-1'|'ap-southeast-1'|'ap-northeast-1' $awsRegion
     * @param 'auto'|'public'|'repo_members'|'password' $defaultPreviewProtection
     */
    public function __construct(
        public readonly float $neonMinCu,
        public readonly float $neonMaxCu,
        public readonly int $neonSuspendTimeoutSeconds,
        public readonly int $neonMaxStorageGb,
        public readonly int $neonMaxPreviewBranches,
        public readonly int $neonPreviewBranchTtlHours,
        public readonly ?int $neonMonthlyBudgetCents,
        public readonly string $neonRegion,
        public readonly int $awsMemoryMb,
        public readonly int $awsTimeoutSeconds,
        public readonly int $awsMaxConcurrency,
        public readonly bool $awsSnapStartEnabled,
        public readonly string $awsRegion,
        public readonly ?int $awsMonthlyBudgetCents,
        public readonly int $skewProtectionMaxAgeSeconds,
        public readonly int $maxRetainedVersions,
        public readonly string $defaultPreviewProtection,
        public readonly ?int $monthlyHostingBudgetCents,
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
            neonMinCu: Coerce::toFloat($data['neonMinCu'] ?? null),
            neonMaxCu: Coerce::toFloat($data['neonMaxCu'] ?? null),
            neonSuspendTimeoutSeconds: Coerce::toInt($data['neonSuspendTimeoutSeconds'] ?? null),
            neonMaxStorageGb: Coerce::toInt($data['neonMaxStorageGb'] ?? null),
            neonMaxPreviewBranches: Coerce::toInt($data['neonMaxPreviewBranches'] ?? null),
            neonPreviewBranchTtlHours: Coerce::toInt($data['neonPreviewBranchTtlHours'] ?? null),
            neonMonthlyBudgetCents: Coerce::toIntOrNull($data['neonMonthlyBudgetCents'] ?? null),
            neonRegion: Coerce::toString($data['neonRegion'] ?? null),
            awsMemoryMb: Coerce::toInt($data['awsMemoryMb'] ?? null),
            awsTimeoutSeconds: Coerce::toInt($data['awsTimeoutSeconds'] ?? null),
            awsMaxConcurrency: Coerce::toInt($data['awsMaxConcurrency'] ?? null),
            awsSnapStartEnabled: Coerce::toBool($data['awsSnapStartEnabled'] ?? null),
            awsRegion: Coerce::toString($data['awsRegion'] ?? null),
            awsMonthlyBudgetCents: Coerce::toIntOrNull($data['awsMonthlyBudgetCents'] ?? null),
            skewProtectionMaxAgeSeconds: Coerce::toInt($data['skewProtectionMaxAgeSeconds'] ?? null),
            maxRetainedVersions: Coerce::toInt($data['maxRetainedVersions'] ?? null),
            defaultPreviewProtection: Coerce::toString($data['defaultPreviewProtection'] ?? null),
            monthlyHostingBudgetCents: Coerce::toIntOrNull($data['monthlyHostingBudgetCents'] ?? null),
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
            'neonMinCu' => $this->neonMinCu,
            'neonMaxCu' => $this->neonMaxCu,
            'neonSuspendTimeoutSeconds' => $this->neonSuspendTimeoutSeconds,
            'neonMaxStorageGb' => $this->neonMaxStorageGb,
            'neonMaxPreviewBranches' => $this->neonMaxPreviewBranches,
            'neonPreviewBranchTtlHours' => $this->neonPreviewBranchTtlHours,
            'neonMonthlyBudgetCents' => $this->neonMonthlyBudgetCents,
            'neonRegion' => $this->neonRegion,
            'awsMemoryMb' => $this->awsMemoryMb,
            'awsTimeoutSeconds' => $this->awsTimeoutSeconds,
            'awsMaxConcurrency' => $this->awsMaxConcurrency,
            'awsSnapStartEnabled' => $this->awsSnapStartEnabled,
            'awsRegion' => $this->awsRegion,
            'awsMonthlyBudgetCents' => $this->awsMonthlyBudgetCents,
            'skewProtectionMaxAgeSeconds' => $this->skewProtectionMaxAgeSeconds,
            'maxRetainedVersions' => $this->maxRetainedVersions,
            'defaultPreviewProtection' => $this->defaultPreviewProtection,
            'monthlyHostingBudgetCents' => $this->monthlyHostingBudgetCents,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
