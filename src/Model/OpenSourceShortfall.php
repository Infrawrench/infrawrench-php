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
 * One bar a repository did not meet. A newer server may add a value.
 *
 * The values `OpenSourceShortfall` accepts.
 *
 * Constants rather than an enum, deliberately: a value added by a newer API version has to
 * deserialize, and `enum::from()` would raise instead.
 */
final class OpenSourceShortfall
{
    public const PRIVATE = 'private';
    public const FORK = 'fork';
    public const ARCHIVED = 'archived';
    public const LICENSE = 'license';
    public const STARS = 'stars';
    public const CONTRIBUTORS = 'contributors';
    public const INACTIVE = 'inactive';

    /**
     * Every value, in the order the spec lists them.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return [
            self::PRIVATE,
            self::FORK,
            self::ARCHIVED,
            self::LICENSE,
            self::STARS,
            self::CONTRIBUTORS,
            self::INACTIVE,
        ];
    }
}
