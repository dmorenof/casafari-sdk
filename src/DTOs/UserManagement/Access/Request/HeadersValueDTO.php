<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\UserManagement\Access\Request;

final class HeadersValueDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', \CasafariSDK\Collections\StringCollection::class];
    protected const array SELECTOR = [
    [
        'json' => [
            'string',
        ],
    ],
    [
        'json' => [
            'array',
        ],
    ],
];
}
