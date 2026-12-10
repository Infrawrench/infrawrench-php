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
use Infrawrench\Sdk\Model\CodeCryptoSettings;
use Infrawrench\Sdk\Model\CodeCryptoSettingsUpdate;
use Infrawrench\Sdk\RequestOptions;

/** `$client->crypto->code->settings` */
final class CryptoCodeSettingsNamespace extends ApiNamespace
{
    /**
     * Get the code scanning settings
     *
     * _Requires permission: `org:settings:write`._
     *
     * GET /api/org/{orgId}/crypto/code/settings
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function get(?string $orgId = null, ?RequestOptions $options = null): CodeCryptoSettings
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'GET',
                path: '/api/org/{orgId}/crypto/code/settings',
                pathParams: ['orgId' => $orgId],
            ),
            $options,
        );

        return CodeCryptoSettings::fromArray(Coerce::toArray($data));
    }

    /**
     * Update the code scanning settings
     *
     * Audit-logged.
     *
     * _Requires permission: `org:settings:write`._
     *
     * PUT /api/org/{orgId}/crypto/code/settings
     *
     * Raises on 400: Bad request
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function update(CodeCryptoSettingsUpdate $body, ?string $orgId = null, ?RequestOptions $options = null): CodeCryptoSettings
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'PUT',
                path: '/api/org/{orgId}/crypto/code/settings',
                pathParams: ['orgId' => $orgId],
                body: $body->toArray(),
                hasBody: true,
            ),
            $options,
        );

        return CodeCryptoSettings::fromArray(Coerce::toArray($data));
    }
}
