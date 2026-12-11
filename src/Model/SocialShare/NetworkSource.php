<?php
/**
 * Hyvä Themes - https://hyva.io
 * Copyright © Hyvä Themes. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Hyva\Theme\Model\SocialShare;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * The registered share options, for the Share options field of the social sharing settings.
 */
class NetworkSource implements OptionSourceInterface
{
    private readonly Networks $networks;

    public function __construct(Networks $networks)
    {
        $this->networks = $networks;
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    public function toOptionArray(): array
    {
        $options = [];
        foreach ($this->networks->getAll() as $code => $network) {
            $options[] = ['value' => $code, 'label' => $network['label']];
        }
        return $options;
    }
}
