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

final class OrgHostingProjectSummary implements \JsonSerializable
{
    /**
     * @param 'static'|'worker'|'hybrid' $runtime
     * @param 'managed'|'ejecting'|'partial'|'ejected' $ejectStatus
     * @param 'auto'|'public'|'repo_members'|'password' $previewProtection
     */
    public function __construct(
        public readonly string $id,
        public readonly string $repositoryId,
        public readonly string $repositoryFullName,
        public readonly string $slug,
        public readonly string $runtime,
        public readonly string $productionUrl,
        public readonly string $ejectStatus,
        public readonly bool $cloudflareEjected,
        public readonly bool $neonEjected,
        public readonly bool $awsEjected,
        public readonly string $previewProtection,
        public readonly int $activePreviewBranches,
        public readonly int $customDomainCount,
        public readonly ?string $lastDeployedAt,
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
            id: Coerce::toString($data['id'] ?? null),
            repositoryId: Coerce::toString($data['repositoryId'] ?? null),
            repositoryFullName: Coerce::toString($data['repositoryFullName'] ?? null),
            slug: Coerce::toString($data['slug'] ?? null),
            runtime: Coerce::toString($data['runtime'] ?? null),
            productionUrl: Coerce::toString($data['productionUrl'] ?? null),
            ejectStatus: Coerce::toString($data['ejectStatus'] ?? null),
            cloudflareEjected: Coerce::toBool($data['cloudflareEjected'] ?? null),
            neonEjected: Coerce::toBool($data['neonEjected'] ?? null),
            awsEjected: Coerce::toBool($data['awsEjected'] ?? null),
            previewProtection: Coerce::toString($data['previewProtection'] ?? null),
            activePreviewBranches: Coerce::toInt($data['activePreviewBranches'] ?? null),
            customDomainCount: Coerce::toInt($data['customDomainCount'] ?? null),
            lastDeployedAt: Coerce::toStringOrNull($data['lastDeployedAt'] ?? null),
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
            'id' => $this->id,
            'repositoryId' => $this->repositoryId,
            'repositoryFullName' => $this->repositoryFullName,
            'slug' => $this->slug,
            'runtime' => $this->runtime,
            'productionUrl' => $this->productionUrl,
            'ejectStatus' => $this->ejectStatus,
            'cloudflareEjected' => $this->cloudflareEjected,
            'neonEjected' => $this->neonEjected,
            'awsEjected' => $this->awsEjected,
            'previewProtection' => $this->previewProtection,
            'activePreviewBranches' => $this->activePreviewBranches,
            'customDomainCount' => $this->customDomainCount,
            'lastDeployedAt' => $this->lastDeployedAt,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
