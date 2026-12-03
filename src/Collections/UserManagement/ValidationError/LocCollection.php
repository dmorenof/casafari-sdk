<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\UserManagement\ValidationError;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CasafariSDK\DTOs\UserManagement\ValidationError\LocDTO> */
final class LocCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\UserManagement\ValidationError\LocDTO::class;
}
