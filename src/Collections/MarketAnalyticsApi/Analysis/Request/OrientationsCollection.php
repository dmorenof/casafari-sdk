<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApi\Analysis\Request;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CasafariSDK\Enums\MarketAnalyticsApi\ExternalOrientationEnum> */
final class OrientationsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\MarketAnalyticsApi\ExternalOrientationEnum::class;
}
