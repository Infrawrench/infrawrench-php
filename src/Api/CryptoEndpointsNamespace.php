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
use Infrawrench\Sdk\Model\CryptoEndpoint;
use Infrawrench\Sdk\Model\CryptoEndpointCreate;
use Infrawrench\Sdk\Model\CryptoEndpointList;
use Infrawrench\Sdk\Model\CryptoEndpointUpdate;
use Infrawrench\Sdk\RequestOptions;

/** `$client->crypto->endpoints` */
final class CryptoEndpointsNamespace extends ApiNamespace
{
    /**
     * Add an endpoint to probe
     *
     * Add one of the organization's own endpoints by hand. Probes connect only to public
     * addresses, checked on the address actually connected to, send no credentials and read
     * nothing past the handshake. An endpoint discovery already found becomes a manual one.
     * Audit-logged.
     *
     * _Requires permission: `org:settings:write`._
     *
     * POST /api/org/{orgId}/crypto/endpoints
     *
     * Raises on 400: Bad request
     *
     * Raises on 409: Conflict
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function create(CryptoEndpointCreate $body, ?string $orgId = null, ?RequestOptions $options = null): CryptoEndpoint
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'POST',
                path: '/api/org/{orgId}/crypto/endpoints',
                pathParams: ['orgId' => $orgId],
                body: $body->toArray(),
                hasBody: true,
            ),
            $options,
        );

        return CryptoEndpoint::fromArray(Coerce::toArray($data));
    }

    /**
     * Remove a manual endpoint
     *
     * Remove an endpoint added by hand, with its probes. A discovered endpoint answers 409: the
     * next discovery would find it again, so turn it off instead. Audit-logged.
     *
     * _Requires permission: `org:settings:write`._
     *
     * DELETE /api/org/{orgId}/crypto/endpoints/{endpointId}
     *
     * Raises on 404: Not found
     *
     * Raises on 409: Conflict
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function delete(string $endpointId, ?string $orgId = null, ?RequestOptions $options = null): void
    {
        $this->transport->request(
            new RequestSpec(
                method: 'DELETE',
                path: '/api/org/{orgId}/crypto/endpoints/{endpointId}',
                pathParams: ['orgId' => $orgId, 'endpointId' => $endpointId],
                accept: 'empty',
            ),
            $options,
        );
    }

    /**
     * List probed endpoints
     *
     * The endpoints probes go to, each with what its latest probe saw. Only the organization's
     * own: hostnames its synced resources expose, SSH hosts it already connects to, and endpoints
     * an admin added.
     *
     * _Requires permission: `resources:read`._
     *
     * GET /api/org/{orgId}/crypto/endpoints
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function get(?string $orgId = null, ?RequestOptions $options = null): CryptoEndpointList
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'GET',
                path: '/api/org/{orgId}/crypto/endpoints',
                pathParams: ['orgId' => $orgId],
            ),
            $options,
        );

        return CryptoEndpointList::fromArray(Coerce::toArray($data));
    }

    /**
     * Probe an endpoint now
     *
     * Run the TLS or SSH handshake against one listed endpoint and return it with what the probe
     * saw. A probe that does not get through is a result with an `errorClass`, not an error.
     * Answers 409 while probing is off, for a disabled endpoint, and within a minute of the
     * endpoint's last probe.
     *
     * _Requires permission: `resources:write`._
     *
     * POST /api/org/{orgId}/crypto/endpoints/{endpointId}/probe
     *
     * Raises on 404: Not found
     *
     * Raises on 409: Conflict
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function probe(string $endpointId, ?string $orgId = null, ?RequestOptions $options = null): CryptoEndpoint
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'POST',
                path: '/api/org/{orgId}/crypto/endpoints/{endpointId}/probe',
                pathParams: ['orgId' => $orgId, 'endpointId' => $endpointId],
            ),
            $options,
        );

        return CryptoEndpoint::fromArray(Coerce::toArray($data));
    }

    /**
     * Edit or turn off an endpoint
     *
     * A manual endpoint can be pointed at another host, port or protocol, which drops what was
     * seen at the old one. A discovered endpoint can only be turned on or off. Audit-logged.
     *
     * _Requires permission: `org:settings:write`._
     *
     * PUT /api/org/{orgId}/crypto/endpoints/{endpointId}
     *
     * Raises on 400: Bad request
     *
     * Raises on 404: Not found
     *
     * Raises on 409: Conflict
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function update(string $endpointId, CryptoEndpointUpdate $body, ?string $orgId = null, ?RequestOptions $options = null): CryptoEndpoint
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'PUT',
                path: '/api/org/{orgId}/crypto/endpoints/{endpointId}',
                pathParams: ['orgId' => $orgId, 'endpointId' => $endpointId],
                body: $body->toArray(),
                hasBody: true,
            ),
            $options,
        );

        return CryptoEndpoint::fromArray(Coerce::toArray($data));
    }
}
