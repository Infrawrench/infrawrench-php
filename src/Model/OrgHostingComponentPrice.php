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

final class OrgHostingComponentPrice implements \JsonSerializable
{
    /** @param 'workers'|'lambda'|'neon'|'hyperdrive'|'registry'|'domains' $category */
    public function __construct(
        public readonly string $component,
        public readonly string $label,
        public readonly string $category,
        public readonly string $unitLabel,
        public readonly float $unitDivisor,
        public readonly float $includedMonthlyUnits,
        public readonly float $priceMicrosPerBlock,
        public readonly string $rateSummary,
        public readonly bool $ejectable,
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
            component: Coerce::toString($data['component'] ?? null),
            label: Coerce::toString($data['label'] ?? null),
            category: Coerce::toString($data['category'] ?? null),
            unitLabel: Coerce::toString($data['unitLabel'] ?? null),
            unitDivisor: Coerce::toFloat($data['unitDivisor'] ?? null),
            includedMonthlyUnits: Coerce::toFloat($data['includedMonthlyUnits'] ?? null),
            priceMicrosPerBlock: Coerce::toFloat($data['priceMicrosPerBlock'] ?? null),
            rateSummary: Coerce::toString($data['rateSummary'] ?? null),
            ejectable: Coerce::toBool($data['ejectable'] ?? null),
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
            'component' => $this->component,
            'label' => $this->label,
            'category' => $this->category,
            'unitLabel' => $this->unitLabel,
            'unitDivisor' => $this->unitDivisor,
            'includedMonthlyUnits' => $this->includedMonthlyUnits,
            'priceMicrosPerBlock' => $this->priceMicrosPerBlock,
            'rateSummary' => $this->rateSummary,
            'ejectable' => $this->ejectable,
        ];
    }

    /** @return array<string, mixed> */
    public function jsonSerialize(): mixed
    {
        return $this->toArray();
    }
}
