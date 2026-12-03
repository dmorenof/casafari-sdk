<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\Api\SearchComparablesResponseV1\ResultsItem;

/** @extends \Dmorenof\SdkRuntime\TypedArray<string> */
final class ListingUrlsCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array ITEM_VALIDATION = [
    'format' => 'uri',
];
}
