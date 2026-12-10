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
use Infrawrench\Sdk\Model\Ok;
use Infrawrench\Sdk\Model\RevokeApiKeyByPossessionRequest;
use Infrawrench\Sdk\Model\RevokeApiKeyByPossessionResult;
use Infrawrench\Sdk\RequestOptions;

/** `$client->apiKeys->revoke` */
final class ApiKeysRevokeNamespace extends ApiNamespace
{
    /**
     * Revoke an API key you hold
     *
     * Revokes the key in the body, whichever organization it belongs to. No credentials are
     * needed: holding the key is the authorization, so anyone who finds a leaked key can end its
     * access at once. The organization's audit log records the revocation.
     *
     * POST /api/api-keys/revoke
     *
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function create(RevokeApiKeyByPossessionRequest $body, ?RequestOptions $options = null): RevokeApiKeyByPossessionResult
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'POST',
                path: '/api/api-keys/revoke',
                body: $body->toArray(),
                hasBody: true,
            ),
            $options,
        );

        return RevokeApiKeyByPossessionResult::fromArray(Coerce::toArray($data));
    }

    /**
     * Revoke an API key
     *
     * _Requires permission: `apikeys:write`._
     *
     * POST /api/org/{orgId}/api-keys/{id}/revoke
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function postOrgOrgIdApiKeysIdRevoke(string $id, ?string $orgId = null, ?RequestOptions $options = null): Ok
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'POST',
                path: '/api/org/{orgId}/api-keys/{id}/revoke',
                pathParams: ['orgId' => $orgId, 'id' => $id],
            ),
            $options,
        );

        return Ok::fromArray(Coerce::toArray($data));
    }
}
