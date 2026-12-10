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
use Infrawrench\Sdk\Model\CryptoDismissal;
use Infrawrench\Sdk\Model\CryptoDismissalCreate;
use Infrawrench\Sdk\RequestOptions;

/** `$client->crypto->dismissals` */
final class CryptoDismissalsNamespace extends ApiNamespace
{
    /**
     * Dismiss a cryptography asset
     *
     * Accept an asset. It leaves the list and the counts, keeps being computed, and is reported
     * under `dismissed=true` for as long as it exists. Idempotent: dismissing an already-dismissed
     * asset rewrites the note and the author. Audit-logged.
     *
     * _Requires permission: `resources:write`._
     *
     * POST /api/org/{orgId}/crypto/dismissals
     *
     * Raises on 400: Bad request
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function create(CryptoDismissalCreate $body, ?string $orgId = null, ?RequestOptions $options = null): CryptoDismissal
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'POST',
                path: '/api/org/{orgId}/crypto/dismissals',
                pathParams: ['orgId' => $orgId],
                body: $body->toArray(),
                hasBody: true,
            ),
            $options,
        );

        return CryptoDismissal::fromArray(Coerce::toArray($data));
    }

    /**
     * Restore a dismissed cryptography asset
     *
     * Undo a dismissal, putting the asset back on the list.
     *
     * _Requires permission: `resources:write`._
     *
     * DELETE /api/org/{orgId}/crypto/dismissals
     *
     * Raises on 400: Bad request
     *
     * Raises on 404: Not found
     *
     * @param string $assetKey An asset's `key`, as the asset list returns it.
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function delete(string $assetKey, ?string $orgId = null, ?RequestOptions $options = null): void
    {
        $this->transport->request(
            new RequestSpec(
                method: 'DELETE',
                path: '/api/org/{orgId}/crypto/dismissals',
                pathParams: ['orgId' => $orgId],
                query: ['assetKey' => $assetKey],
                accept: 'empty',
            ),
            $options,
        );
    }
}
