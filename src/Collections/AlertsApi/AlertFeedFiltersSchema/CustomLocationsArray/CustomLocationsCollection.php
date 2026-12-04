<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApi\AlertFeedFiltersSchema\CustomLocationsArray;

/** @extends \SDKGenerator\Runtime\TypedArray<\CasafariSDK\Collections\AlertsApi\AlertFeedFiltersSchema\CustomLocationsCollection> */
final class CustomLocationsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \CasafariSDK\Collections\AlertsApi\AlertFeedFiltersSchema\CustomLocationsCollection::class;
    protected const array ITEM_VALIDATION = [
    'minItems' => 4,
    'maxItems' => 25,
];
}
