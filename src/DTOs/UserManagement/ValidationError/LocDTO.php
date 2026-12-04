<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\UserManagement\ValidationError;

final class LocDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['string', 'int'];
    protected const array SELECTOR = [
    [
        'json' => [
            'string',
        ],
    ],
    [
        'json' => [
            'integer',
        ],
    ],
];
}
