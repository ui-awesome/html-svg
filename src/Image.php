<?php

declare(strict_types=1);

namespace UIAwesome\Html\Svg;

use BackedEnum;
use UIAwesome\Html\Attribute\{HasDecoding, HasFetchpriority};
use UIAwesome\Html\Core\Element\BaseVoid;
use UIAwesome\Html\Svg\Internal\{
    HasDimensions,
    HasHref,
    HasOpacity,
    HasPosition,
    HasPreserveAspectRatio,
    HasTransform,
    RendersEmptySvg,
};
use UIAwesome\Html\Svg\Tag\SvgVoid;

/**
 * Represents the SVG `<image>` (image) element for embedding bitmap images.
 *
 * Provides a concrete `<image>` element implementation that returns {@see SvgVoid::IMAGE} and provides linking,
 * geometry, presentation, and transform attribute methods.
 *
 * The `<image>` element embeds an external image into the SVG.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/image
 * {@see BaseVoid} for the base implementation.
 */
final class Image extends BaseVoid
{
    use HasDecoding;
    use HasDimensions;
    use HasFetchpriority;
    use HasHref;
    use HasOpacity;
    use HasPosition;
    use HasPreserveAspectRatio;
    use HasTransform;
    use RendersEmptySvg;

    /**
     * Returns the tag enumeration for the `<image>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<image>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    protected function getTag(): BackedEnum
    {
        return SvgVoid::IMAGE;
    }
}
