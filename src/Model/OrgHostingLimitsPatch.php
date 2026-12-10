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

final class OrgHostingLimitsPatch implements \JsonSerializable
{
    /**
     * @param 'aws-us-east-1'|'aws-us-east-2'|'aws-us-west-2'|'aws-eu-central-1'|'aws-ap-southeast-1'|null $neonRegion
     * @param 'us-east-1'|'us-east-2'|'us-west-2'|'eu-west-1'|'eu-central-1'|'ap-southeast-1'|'ap-northeast-1'|null $awsRegion
     * @param 'auto'|'public'|'repo_members'|'password'|null $defaultPreviewProtection
     */
    public function __construct(
        public readonly ?float $neonMinCu = null,
        public readonly ?float $neonMaxCu = null,
        public readonly ?int $neonSuspendTimeoutSeconds = null,
        public readonly ?int $neonMaxStorageGb = null,
        public readonly ?int $neonMaxPreviewBranches = null,
        public readonly ?int $neonPreviewBranchTtlHours = null,
        public readonly ?int $neonMonthlyBudgetCents = null,
        public readonly ?string $neonRegion = null,
        public readonly ?int $awsMemoryMb = null,
        public readonly ?int $awsTimeoutSeconds = null,
        public readonly ?int $awsMaxConcurrency = null,
        public readonly ?bool $awsSnapStartEnabled = null,
        public readonly ?string $awsRegion = null,
        public readonly ?int $awsMonthlyBudgetCents = null,
        public readonly ?int $skewProtectionMaxAgeSeconds = null,
        public readonly ?int $maxRetainedVersions = null,
        public readonly ?string $defaultPreviewProtection = null,
        public readonly ?int $monthlyHostingBudgetCents = null,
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
            neonMinCu: Coerce::toFloatOrNull($data['neonMinCu'] ?? null),
            neonMaxCu: Coerce::toFloatOrNull($data['neonMaxCu'] ?? null),
            neonSuspendTimeoutSeconds: Coerce::toIntOrNull($data['neonSuspendTimeoutSeconds'] ?? null),
            neonMaxStorageGb: Coerce::toIntOrNull($data['neonMaxStorageGb'] ?? null),
            neonMaxPreviewBranches: Coerce::toIntOrNull($data['neonMaxPreviewBranches'] ?? null),
            neonPreviewBranchTtlHours: Coerce::toIntOrNull($data['neonPreviewBranchTtlHours'] ?? null),
            neonMonthlyBudgetCents: Coerce::toIntOrNull($data['neonMonthlyBudgetCents'] ?? null),
            neonRegion: Coerce::toStringOrNull($data['neonRegion'] ?? null),
            awsMemoryMb: Coerce::toIntOrNull($data['awsMemoryMb'] ?? null),
            awsTimeoutSeconds: Coerce::toIntOrNull($data['awsTimeoutSeconds'] ?? null),
            awsMaxConcurrency: Coerce::toIntOrNull($data['awsMaxConcurrency'] ?? null),
            awsSnapStartEnabled: Coerce::toBoolOrNull($data['awsSnapStartEnabled'] ?? null),
            awsRegion: Coerce::toStringOrNull($data['awsRegion'] ?? null),
            awsMonthlyBudgetCents: Coerce::toIntOrNull($data['awsMonthlyBudgetCents'] ?? null),
            skewProtectionMaxAgeSeconds: Coerce::toIntOrNull($data['skewProtectionMaxAgeSeconds'] ?? null),
            maxRetainedVersions: Coerce::toIntOrNull($data['maxRetainedVersions'] ?? null),
            defaultPreviewProtection: Coerce::toStringOrNull($data['defaultPreviewProtection'] ?? null),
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
        $payload = [
        ];
        if ($this->neonMinCu !== null) {
            $payload['neonMinCu'] = $this->neonMinCu;
        }
        if ($this->neonMaxCu !== null) {
            $payload['neonMaxCu'] = $this->neonMaxCu;
        }
        if ($this->neonSuspendTimeoutSeconds !== null) {
            $payload['neonSuspendTimeoutSeconds'] = $this->neonSuspendTimeoutSeconds;
        }
        if ($this->neonMaxStorageGb !== null) {
            $payload['neonMaxStorageGb'] = $this->neonMaxStorageGb;
        }
        if ($this->neonMaxPreviewBranches !== null) {
            $payload['neonMaxPreviewBranches'] = $this->neonMaxPreviewBranches;
        }
        if ($this->neonPreviewBranchTtlHours !== null) {
            $payload['neonPreviewBranchTtlHours'] = $this->neonPreviewBranchTtlHours;
        }
        if ($this->neonMonthlyBudgetCents !== null) {
            $payload['neonMonthlyBudgetCents'] = $this->neonMonthlyBudgetCents;
        }
        if ($this->neonRegion !== null) {
            $payload['neonRegion'] = $this->neonRegion;
        }
        if ($this->awsMemoryMb !== null) {
            $payload['awsMemoryMb'] = $this->awsMemoryMb;
        }
        if ($this->awsTimeoutSeconds !== null) {
            $payload['awsTimeoutSeconds'] = $this->awsTimeoutSeconds;
        }
        if ($this->awsMaxConcurrency !== null) {
            $payload['awsMaxConcurrency'] = $this->awsMaxConcurrency;
        }
        if ($this->awsSnapStartEnabled !== null) {
            $payload['awsSnapStartEnabled'] = $this->awsSnapStartEnabled;
        }
        if ($this->awsRegion !== null) {
            $payload['awsRegion'] = $this->awsRegion;
        }
        if ($this->awsMonthlyBudgetCents !== null) {
            $payload['awsMonthlyBudgetCents'] = $this->awsMonthlyBudgetCents;
        }
        if ($this->skewProtectionMaxAgeSeconds !== null) {
            $payload['skewProtectionMaxAgeSeconds'] = $this->skewProtectionMaxAgeSeconds;
        }
        if ($this->maxRetainedVersions !== null) {
            $payload['maxRetainedVersions'] = $this->maxRetainedVersions;
        }
        if ($this->defaultPreviewProtection !== null) {
            $payload['defaultPreviewProtection'] = $this->defaultPreviewProtection;
        }
        if ($this->monthlyHostingBudgetCents !== null) {
            $payload['monthlyHostingBudgetCents'] = $this->monthlyHostingBudgetCents;
        }

        return $payload;
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
