<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApi\AlertFeedFiltersSchema;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CasafariSDK\Enums\AlertsApi\ConditionEnum> */
final class ConditionsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\AlertsApi\ConditionEnum::class;
}
