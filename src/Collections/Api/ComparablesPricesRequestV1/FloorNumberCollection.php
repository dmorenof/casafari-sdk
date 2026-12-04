<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api\ComparablesPricesRequestV1;

/** @extends \SDKGenerator\Runtime\TypedArray<int> */
final class FloorNumberCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'integer';
    protected const array ITEM_VALIDATION = [
    'minimum' => -250.0,
    'maximum' => 250.0,
];
}
