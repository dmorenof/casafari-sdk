<?php
declare(strict_types=1);

namespace CasafariSDK\Collections\AlertsApi\HTTPValidationError;

/** @extends \Dmorenof\SdkRuntime\TypedArray<\CasafariSDK\DTOs\AlertsApi\ValidationError> */
final class DetailCollection extends \Dmorenof\SdkRuntime\TypedArray
{
    protected string $expected_type = \CasafariSDK\DTOs\AlertsApi\ValidationError::class;
}
