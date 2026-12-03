<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApi\Analysis\Request;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CasafariSDK\Enums\MarketAnalyticsApi\ExternalEnergyRatingEnum> */
final class EnergyRatingsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\MarketAnalyticsApi\ExternalEnergyRatingEnum::class;
}
