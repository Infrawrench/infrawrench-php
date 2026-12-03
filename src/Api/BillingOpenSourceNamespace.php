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
use Infrawrench\Sdk\Model\OpenSourceStatus;
use Infrawrench\Sdk\Model\OpenSourceVerification;
use Infrawrench\Sdk\Model\OpenSourceVerifyRequest;
use Infrawrench\Sdk\RequestOptions;

/** `$client->billing->openSource` */
final class BillingOpenSourceNamespace extends ApiNamespace
{
    /**
     * Get the organization's open source plan and what qualifies
     *
     * _Requires permission: `billing:read`._
     *
     * GET /api/org/{orgId}/billing/open-source
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function get(?string $orgId = null, ?RequestOptions $options = null): OpenSourceStatus
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'GET',
                path: '/api/org/{orgId}/billing/open-source',
                pathParams: ['orgId' => $orgId],
            ),
            $options,
        );

        return OpenSourceStatus::fromArray(Coerce::toArray($data));
    }

    /**
     * Verify a GitHub organization for the open source plan
     *
     * Checks the GitHub organisation behind one of this organisation's GitHub App installations
     * (installing the app on an organisation takes one of its owners, which is the proof of
     * control) and grants a complimentary plan when one of its public repositories qualifies. A
     * 200 with `granted: false` lists what each repository missed. 404 when the installation is
     * not one this organisation connected, 400 when it is on a personal account or no longer
     * installed, 409 when the GitHub organisation already backs another organisation's plan, 503
     * when GitHub cannot be asked or no GitHub App is configured.
     *
     * _Requires permission: `billing:write`._
     *
     * POST /api/org/{orgId}/billing/open-source/verify
     *
     * Raises on 400: Bad request
     *
     * Raises on 404: Not found
     *
     * Raises on 409: Conflict
     *
     * Raises on 503: A backing service this endpoint depends on is not available
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function verify(OpenSourceVerifyRequest $body, ?string $orgId = null, ?RequestOptions $options = null): OpenSourceVerification
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'POST',
                path: '/api/org/{orgId}/billing/open-source/verify',
                pathParams: ['orgId' => $orgId],
                body: $body->toArray(),
                hasBody: true,
            ),
            $options,
        );

        return OpenSourceVerification::fromArray(Coerce::toArray($data));
    }
}
