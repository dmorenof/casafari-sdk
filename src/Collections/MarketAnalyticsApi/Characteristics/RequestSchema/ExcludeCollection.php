<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\MarketAnalyticsApi\Characteristics\RequestSchema;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CasafariSDK\Enums\MarketAnalyticsApi\ExternalCharacteristicEnum> */
final class ExcludeCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\MarketAnalyticsApi\ExternalCharacteristicEnum::class;
}
