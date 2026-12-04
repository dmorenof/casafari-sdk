<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api\SearchComparablesResponseV1\ResultsItem;

/** @extends \SDKGenerator\Runtime\TypedArray<string> */
final class ListingUrlsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array ITEM_VALIDATION = [
    'format' => 'uri',
];
}
