<?php
/**
 * Hyvä Themes - https://hyva.io
 * Copyright © Hyvä Themes. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Hyva\Theme\Model\SocialShare;

/**
 * What a share menu shares, given to its template as the "share_data" block argument.
 */
interface ShareDataInterface
{
    /**
     * Url to share, a share menu renders nothing without it.
     */
    public function getShareUrl(): string;

    /**
     * Title of the shared page, the text of the share options.
     */
    public function getShareTitle(): string;

    /**
     * Image url for share options with an {image} placeholder, such as Pinterest; empty without an image.
     */
    public function getShareImage(): string;
}
