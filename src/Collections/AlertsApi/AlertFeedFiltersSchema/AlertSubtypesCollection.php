<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApi\AlertFeedFiltersSchema;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CasafariSDK\Enums\AlertsApi\AlertSubtypeEnum> */
final class AlertSubtypesCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CasafariSDK\Enums\AlertsApi\AlertSubtypeEnum::class;
}
