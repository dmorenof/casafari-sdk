<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api\AlertsFeedV1\Filter;

/** @extends \SDKGenerator\Runtime\TypedArray<int> */
final class ListingIdsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'integer';
    protected const array ITEM_VALIDATION = [
    'minimum' => 1.0,
];
}
