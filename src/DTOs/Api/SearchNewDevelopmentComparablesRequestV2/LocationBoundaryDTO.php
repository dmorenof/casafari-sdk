<?php
declare(strict_types=1);

namespace CasafariSDK\DTOs\Api\SearchNewDevelopmentComparablesRequestV2;

/**
 * Location to search within. Can be defined as a polygon of geo-points or a circle with a given target point and a distance. Only one value should be provided.
 */
final class LocationBoundaryDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
    'polygon' => [
        'minItems' => 4,
    ],
];

    /**
     * Circle boundary to search within.
     */
    public \CasafariSDK\DTOs\Api\SearchNewDevelopmentComparablesRequestV2\LocationBoundary\CircleDTO $circle;
    /**
     * Closed polygon of geo-points to search within. First and last points must match. 
     */
    public \CasafariSDK\Collections\Api\SearchNewDevelopmentComparablesRequestV2\LocationBoundary\PolygonCollection $polygon {
        set {
            $this->assigning('polygon', $value);
            $this->polygon = $value;
        }
    }

}
