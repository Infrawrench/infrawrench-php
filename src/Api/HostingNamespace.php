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
use Infrawrench\Sdk\Model\OrgHostingProjectList;
use Infrawrench\Sdk\Model\OrgHostingUsageSummary;
use Infrawrench\Sdk\RequestOptions;

/** `$client->hosting` */
final class HostingNamespace extends ApiNamespace
{
    /** `$client->hosting->settings` */
    public readonly HostingSettingsNamespace $settings;

    public function __construct(Transport $transport)
    {
        parent::__construct($transport);
        $this->settings = new HostingSettingsNamespace($this->transport);
    }

    /**
     * List Ombud hosted projects in the organization
     *
     * _Requires permission: `git:read`._
     *
     * GET /api/org/{orgId}/hosting/projects
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function projects(?string $orgId = null, ?RequestOptions $options = null): OrgHostingProjectList
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'GET',
                path: '/api/org/{orgId}/hosting/projects',
                pathParams: ['orgId' => $orgId],
            ),
            $options,
        );

        return OrgHostingProjectList::fromArray(Coerce::toArray($data));
    }

    /**
     * Get monthly managed hosting usage and estimated cost
     *
     * _Requires permission: `git:read`._
     *
     * GET /api/org/{orgId}/hosting/usage
     *
     * @param string|null $orgId Organization id. Defaults to the `orgId` the client was constructed with.
     * @throws \Infrawrench\Sdk\ApiException on any non-2xx response.
     * @throws \Infrawrench\Sdk\MissingParameterException if a path parameter has no value.
     */
    public function usage(?string $orgId = null, ?string $month = null, ?RequestOptions $options = null): OrgHostingUsageSummary
    {
        $data = $this->transport->request(
            new RequestSpec(
                method: 'GET',
                path: '/api/org/{orgId}/hosting/usage',
                pathParams: ['orgId' => $orgId],
                query: ['month' => $month],
            ),
            $options,
        );

        return OrgHostingUsageSummary::fromArray(Coerce::toArray($data));
    }
}
