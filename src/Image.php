<?php

declare(strict_types=1);

namespace uiawesome\html\svg;

use BackedEnum;
use Override;
use uiawesome\html\core\attribute\{HasCrossorigin, HasDecoding, HasFetchpriority};
use uiawesome\html\svg\internal\{
    BaseSvgVoid,
    HasDimensions,
    HasHref,
    HasOpacity,
    HasPosition,
    HasPreserveAspectRatio,
    HasTransform,
};
use uiawesome\html\svg\tag\SvgVoid;

/**
 * Represents the SVG `<image>` (image) element for embedding bitmap images.
 *
 * Provides a concrete `<image>` element implementation that returns {@see SvgVoid::IMAGE} and provides linking,
 * geometry, presentation, and transform attribute methods.
 *
 * The `<image>` element embeds an external image into the SVG.
 *
 * @see https://developer.mozilla.org/en-US/docs/Web/SVG/Element/image
 * {@see BaseSvgVoid} for the base implementation.
 */
final class Image extends BaseSvgVoid
{
    use HasCrossorigin;
    use HasDecoding;
    use HasDimensions;
    use HasFetchpriority;
    use HasHref;
    use HasOpacity;
    use HasPosition;
    use HasPreserveAspectRatio;
    use HasTransform;

    /**
     * Returns the tag enumeration for the `<image>` element.
     *
     * @return BackedEnum Tag enumeration instance for `<image>`.
     *
     * {@see SvgVoid} for valid SVG void-level tags.
     */
    #[Override]
    protected function getTag(): BackedEnum
    {
        return SvgVoid::IMAGE;
    }
}
