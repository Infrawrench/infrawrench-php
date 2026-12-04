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

namespace Infrawrench\Sdk\Api;

use Infrawrench\Sdk\Internal\ApiNamespace;
use Infrawrench\Sdk\Internal\Coerce;
use Infrawrench\Sdk\Internal\RequestSpec;
use Infrawrench\Sdk\Model\CodeCryptoRepository;
use Infrawrench\Sdk\Model\CodeCryptoRepositoryCreate;
use Infrawrench\Sdk\Model\CodeCryptoRepositoryList;
use Infrawrench\Sdk\Model\CodeCryptoRepositoryUpdate;
use Infrawrench\Sdk\RequestOptions;

/** `$client->crypto->code->repositories` */
final class CryptoCodeRepositoriesNamespace extends ApiNamespace
{
    /**
     * List a GitHub repository for scanning
     *
     * The installation has to be one the organization connected. The first scan is asked for at
     * once. Answers 409 for a repository already on the list. Audit-logged.
     *
     * _Requires permission: `org:settings:write`._
     *
     * POST /api/org/{orgId}/crypto/code/repositories
     *
     * Raises on 400: Bad request
     *
     * Raises on 409: Conflict
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function create(CodeCryptoRepositoryCreate $body, ?string $orgId = null, ?RequestOptions $options = null): CodeCryptoRepository
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'POST',
                path: '/api/org/{orgId}/crypto/code/repositories',
                pathParams: ['orgId' => $orgId],
                body: $body->toArray(),
                hasBody: true,
            ),
            $options,
        );

        return CodeCryptoRepository::fromArray(Coerce::toArray($data));
    }

    /**
     * Take a repository off the list
     *
     * Removes the repository with its scans. Its dismissals are kept by the repository's name, so
     * they apply again if it is listed again. Audit-logged.
     *
     * _Requires permission: `org:settings:write`._
     *
     * DELETE /api/org/{orgId}/crypto/code/repositories/{repositoryId}
     *
     * Raises on 404: Not found
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function delete(string $repositoryId, ?string $orgId = null, ?RequestOptions $options = null): void
    {
        $this->transport->request(
            new RequestSpec(
                method: 'DELETE',
                path: '/api/org/{orgId}/crypto/code/repositories/{repositoryId}',
                pathParams: ['orgId' => $orgId, 'repositoryId' => $repositoryId],
                accept: 'empty',
            ),
            $options,
        );
    }

    /**
     * List scanned GitHub repositories
     *
     * The GitHub repositories the organization listed for cryptography scanning, each with the
     * counts of its newest finished scan and that scan's caps and skipped files. A scan reads the
     * default branch through the organization's GitHub App installation with static analysis only;
     * nothing from a repository is run and no file content is stored.
     *
     * _Requires permission: `resources:read`._
     *
     * GET /api/org/{orgId}/crypto/code/repositories
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function get(?string $orgId = null, ?RequestOptions $options = null): CodeCryptoRepositoryList
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'GET',
                path: '/api/org/{orgId}/crypto/code/repositories',
                pathParams: ['orgId' => $orgId],
            ),
            $options,
        );

        return CodeCryptoRepositoryList::fromArray(Coerce::toArray($data));
    }

    /**
     * Scan a repository now
     *
     * Asks for a scan of the default branch's head. The scan is queued, not run by this request:
     * the scanner starts it within a minute, and the repository's `runningScan` and `lastScan` say
     * how it went. Answers 409 for a repository that is off, while a scan is already waiting or
     * running, and within a minute of its last scan.
     *
     * _Requires permission: `resources:write`._
     *
     * POST /api/org/{orgId}/crypto/code/repositories/{repositoryId}/scan
     *
     * Raises on 404: Not found
     *
     * Raises on 409: Conflict
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function scan(string $repositoryId, ?string $orgId = null, ?RequestOptions $options = null): CodeCryptoRepository
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'POST',
                path: '/api/org/{orgId}/crypto/code/repositories/{repositoryId}/scan',
                pathParams: ['orgId' => $orgId, 'repositoryId' => $repositoryId],
            ),
            $options,
        );

        return CodeCryptoRepository::fromArray(Coerce::toArray($data));
    }

    /**
     * Turn scanning of a repository on or off
     *
     * _Requires permission: `org:settings:write`._
     *
     * PUT /api/org/{orgId}/crypto/code/repositories/{repositoryId}
     *
     * Raises on 400: Bad request
     *
     * Raises on 404: Not found
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function update(string $repositoryId, CodeCryptoRepositoryUpdate $body, ?string $orgId = null, ?RequestOptions $options = null): CodeCryptoRepository
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'PUT',
                path: '/api/org/{orgId}/crypto/code/repositories/{repositoryId}',
                pathParams: ['orgId' => $orgId, 'repositoryId' => $repositoryId],
                body: $body->toArray(),
                hasBody: true,
            ),
            $options,
        );

        return CodeCryptoRepository::fromArray(Coerce::toArray($data));
    }
}
