<?php

/*
 * infrawrench/sdk v1.138.0 | MIT | Copyright (c) 2026 Infrawrench Services, Inc.
 * https://github.com/Infrawrench/Infrawrench
 *
 * Generated from the Infrawrench API OpenAPI 3.1 spec (API version 1.138.0).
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
use Infrawrench\Sdk\Model\CodeCryptoAssetList;
use Infrawrench\Sdk\Model\QuantumStatus;
use Infrawrench\Sdk\RequestOptions;

/** `$client->crypto->code` */
final class CryptoCodeNamespace extends ApiNamespace
{
    /** `$client->crypto->code->dismissals` */
    public readonly CryptoCodeDismissalsNamespace $dismissals;

    /** `$client->crypto->code->repositories` */
    public readonly CryptoCodeRepositoriesNamespace $repositories;

    /** `$client->crypto->code->settings` */
    public readonly CryptoCodeSettingsNamespace $settings;

    public function __construct(Transport $transport)
    {
        parent::__construct($transport);
        $this->dismissals = new CryptoCodeDismissalsNamespace($this->transport);
        $this->repositories = new CryptoCodeRepositoriesNamespace($this->transport);
        $this->settings = new CryptoCodeSettingsNamespace($this->transport);
    }

    /**
     * List cryptography found in GitHub repositories
     *
     * The assets of each listed repository's newest finished scan, most urgent first. Every one is
     * a static finding. A committed private key is listed by its type and its place, with
     * `detail.leakedPrivateKey`; nothing of the key is stored.
     *
     * _Requires permission: `resources:read`._
     *
     * GET /api/org/{orgId}/crypto/code/assets
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @param QuantumStatus::*|null $status
     * @param '1'|'2'|'3'|'4'|null $priority
     * @param 'key-exchange'|'encryption'|'signature'|'certificate'|'stored-key'|'ssh-host-key'|'ssh-user-key'|'library'|null $usage
     * @param string|null $path Only files whose path starts with this.
     * @param 'true'|'false'|null $dismissed `true` lists the dismissed assets in place of the live ones.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function assets(?string $orgId = null, ?string $repositoryId = null, ?string $status = null, ?string $priority = null, ?string $usage = null, ?string $path = null, ?string $dismissed = null, ?string $limit = null, ?RequestOptions $options = null): CodeCryptoAssetList
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'GET',
                path: '/api/org/{orgId}/crypto/code/assets',
                pathParams: ['orgId' => $orgId],
                query: ['repositoryId' => $repositoryId, 'status' => $status, 'priority' => $priority, 'usage' => $usage, 'path' => $path, 'dismissed' => $dismissed, 'limit' => $limit],
            ),
            $options,
        );

        return CodeCryptoAssetList::fromArray(Coerce::toArray($data));
    }
}
