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
use Infrawrench\Sdk\Model\CryptoSettings;
use Infrawrench\Sdk\Model\CryptoSettingsUpdate;
use Infrawrench\Sdk\RequestOptions;

/** `$client->crypto->settings` */
final class CryptoSettingsNamespace extends ApiNamespace
{
    /**
     * Get the quantum readiness settings
     *
     * An organization that never saved reads the shipped defaults: probing on, newly introduced
     * classical cryptography a `should-fix`.
     *
     * _Requires permission: `org:settings:write`._
     *
     * GET /api/org/{orgId}/crypto/settings
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function get(?string $orgId = null, ?RequestOptions $options = null): CryptoSettings
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'GET',
                path: '/api/org/{orgId}/crypto/settings',
                pathParams: ['orgId' => $orgId],
            ),
            $options,
        );

        return CryptoSettings::fromArray(Coerce::toArray($data));
    }

    /**
     * Update the quantum readiness settings
     *
     * Turning probing off stops scheduled probes and refuses probes asked for by hand. What
     * earlier probes saw stays in the inventory. Audit-logged.
     *
     * _Requires permission: `org:settings:write`._
     *
     * PUT /api/org/{orgId}/crypto/settings
     *
     * Raises on 400: Bad request
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function update(CryptoSettingsUpdate $body, ?string $orgId = null, ?RequestOptions $options = null): CryptoSettings
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'PUT',
                path: '/api/org/{orgId}/crypto/settings',
                pathParams: ['orgId' => $orgId],
                body: $body->toArray(),
                hasBody: true,
            ),
            $options,
        );

        return CryptoSettings::fromArray(Coerce::toArray($data));
    }
}
