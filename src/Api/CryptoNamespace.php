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

namespace Infrawrench\Sdk\Api;

use Infrawrench\Sdk\Internal\ApiNamespace;
use Infrawrench\Sdk\Internal\Coerce;
use Infrawrench\Sdk\Internal\RequestSpec;
use Infrawrench\Sdk\Internal\Transport;
use Infrawrench\Sdk\Model\CryptoAssetList;
use Infrawrench\Sdk\Model\CryptoForgeLink;
use Infrawrench\Sdk\Model\CryptoInventorySource;
use Infrawrench\Sdk\Model\CryptoSummary;
use Infrawrench\Sdk\Model\QuantumStatus;
use Infrawrench\Sdk\RequestOptions;

/** `$client->crypto` */
final class CryptoNamespace extends ApiNamespace
{
    /** `$client->crypto->code` */
    public readonly CryptoCodeNamespace $code;

    /** `$client->crypto->dismissals` */
    public readonly CryptoDismissalsNamespace $dismissals;

    /** `$client->crypto->endpoints` */
    public readonly CryptoEndpointsNamespace $endpoints;

    /** `$client->crypto->settings` */
    public readonly CryptoSettingsNamespace $settings;

    public function __construct(Transport $transport)
    {
        parent::__construct($transport);
        $this->code = new CryptoCodeNamespace($this->transport);
        $this->dismissals = new CryptoDismissalsNamespace($this->transport);
        $this->endpoints = new CryptoEndpointsNamespace($this->transport);
        $this->settings = new CryptoSettingsNamespace($this->transport);
    }

    /**
     * List cryptography assets
     *
     * Every place the inventory found public-key cryptography, most urgent first. Each asset names
     * its source and is never merged with another source's. Assets the organization dismissed are
     * left out unless `dismissed=true`, which lists those instead, each with its dismissal. SSH
     * keys the organization holds are included only for a caller with `ssh-keys:read`.
     *
     * _Requires permission: `resources:read`._
     *
     * GET /api/org/{orgId}/crypto/assets
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @param CryptoInventorySource::*|null $source
     * @param QuantumStatus::*|null $status
     * @param '1'|'2'|'3'|'4'|null $priority Only this priority.
     * @param string|null $accountId Only assets on this account's resources.
     * @param 'true'|'false'|null $dismissed `true` lists the dismissed assets in place of the live ones.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function assets(?string $orgId = null, ?string $source = null, ?string $status = null, ?string $priority = null, ?string $accountId = null, ?string $dismissed = null, ?string $limit = null, ?RequestOptions $options = null): CryptoAssetList
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'GET',
                path: '/api/org/{orgId}/crypto/assets',
                pathParams: ['orgId' => $orgId],
                query: ['source' => $source, 'status' => $status, 'priority' => $priority, 'accountId' => $accountId, 'dismissed' => $dismissed, 'limit' => $limit],
            ),
            $options,
        );

        return CryptoAssetList::fromArray(Coerce::toArray($data));
    }

    /**
     * Export the inventory as a CycloneDX CBOM
     *
     * The inventory as a CycloneDX 1.7 cryptography bill of materials. Every asset is in it,
     * dismissed ones included: a dismissal is the organization's decision about an asset, not a
     * statement that it is gone. What the scanner found in listed GitHub repositories is in it
     * too, each file named `github.com/<owner>/<name>/<path>`; past 50,000 of those the rest are
     * left out and the `X-Infrawrench-Code-Assets-Omitted` response header says how many. No key,
     * certificate or secret is in the document.
     *
     * _Requires permission: `resources:read`._
     *
     * GET /api/org/{orgId}/crypto/cbom
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function cbom(?string $orgId = null, ?RequestOptions $options = null): string
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'GET',
                path: '/api/org/{orgId}/crypto/cbom',
                pathParams: ['orgId' => $orgId],
            ),
            $options,
        );

        return Coerce::toString($data);
    }

    /**
     * Link to the code inventory on git.infrawrench.com
     *
     * Where the organization's repositories' cryptography inventory is shown: its namespace's
     * Cryptography page on git.infrawrench.com. A link only. The forge decides who reads each
     * repository, so this API never counts or lists what is behind it.
     *
     * _Requires permission: `resources:read`._
     *
     * GET /api/org/{orgId}/crypto/forge
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function forge(?string $orgId = null, ?RequestOptions $options = null): CryptoForgeLink
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'GET',
                path: '/api/org/{orgId}/crypto/forge',
                pathParams: ['orgId' => $orgId],
            ),
            $options,
        );

        return CryptoForgeLink::fromArray(Coerce::toArray($data));
    }

    /**
     * Summarize the cryptography inventory
     *
     * Counts of the organization's public-key cryptography by quantum status, priority and source,
     * the state of its endpoints, and the published deadlines with their sources. Computed from
     * already-synced resource state, the keys Infrawrench holds and the latest endpoint probes; no
     * provider API calls are made. `unknown` is its own bucket and is never folded into another.
     *
     * _Requires permission: `resources:read`._
     *
     * GET /api/org/{orgId}/crypto
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function get(?string $orgId = null, ?RequestOptions $options = null): CryptoSummary
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'GET',
                path: '/api/org/{orgId}/crypto',
                pathParams: ['orgId' => $orgId],
            ),
            $options,
        );

        return CryptoSummary::fromArray(Coerce::toArray($data));
    }
}
