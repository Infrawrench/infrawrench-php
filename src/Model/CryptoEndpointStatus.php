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

namespace Infrawrench\Sdk\Model;

/**
 * The key exchange the latest probe found. `unreachable`: the probe did not get through (a private
 * address, a refused connection, a timeout), which says nothing about the endpoint's cryptography.
 * `not-probed`: no probe has run yet.
 *
 * The values `CryptoEndpointStatus` accepts.
 *
 * Constants rather than an enum, deliberately: a value added by a newer API version has to
 * deserialize, and `enum::from()` would raise instead.
 */
final class CryptoEndpointStatus
{
    public const VULNERABLE = 'vulnerable';
    public const UNKNOWN = 'unknown';
    public const HYBRID = 'hybrid';
    public const PQ = 'pq';
    public const UNREACHABLE = 'unreachable';
    public const NOT_PROBED = 'not-probed';

    /**
     * Every value, in the order the spec lists them.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return [
            self::VULNERABLE,
            self::UNKNOWN,
            self::HYBRID,
            self::PQ,
            self::UNREACHABLE,
            self::NOT_PROBED,
        ];
    }
}
