<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\UserManagement\HTTPValidationError;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CasafariSDK\DTOs\UserManagement\ValidationError> */
final class DetailCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\UserManagement\ValidationError::class;
}
