<?php
/**
 * Hyvä Themes - https://hyva.io
 * Copyright © Hyvä Themes. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Hyva\Theme\ViewModel;

use Hyva\Theme\Model\SocialShare\Networks;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * The settings of Stores > Configuration > Hyvä Themes > General > Social Sharing and the share links of a share menu.
 *
 * Copy link, share via email and the share options of the device are part of every share menu, the share options
 * selected in the settings come on top.
 */
class SocialShare implements ArgumentInterface
{
    public const XML_PATH_ENABLED = 'hyva_theme_general/social_share/enabled';
    public const XML_PATH_NETWORKS = 'hyva_theme_general/social_share/networks';
    public const EMAIL_URL = 'mailto:?subject={title}&body={url}';

    private readonly ScopeConfigInterface $scopeConfig;

    private readonly Networks $networks;

    public function __construct(ScopeConfigInterface $scopeConfig, Networks $networks)
    {
        $this->scopeConfig = $scopeConfig;
        $this->networks = $networks;
    }

    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE);
    }

    /**
     * Mailto link of the share via email option.
     */
    public function getEmailUrl(string $url, string $title): string
    {
        return $this->networks->buildUrl(self::EMAIL_URL, $url, $title);
    }

    /**
     * Links of the share options selected in the settings, in sort order.
     *
     * @return array<int, array{code: string, label: string, href: string, icon: string}>
     */
    public function getLinks(string $url, string $title, string $image = ''): array
    {
        $enabled = array_filter(array_map('trim', explode(
            ',',
            (string) $this->scopeConfig->getValue(self::XML_PATH_NETWORKS, ScopeInterface::SCOPE_STORE)
        )));

        $links = [];
        foreach ($this->networks->getAll() as $code => $network) {
            if (!in_array($code, $enabled, true)) {
                continue;
            }
            $links[] = [
                'code' => $code,
                'label' => $network['label'],
                'href' => $this->networks->buildUrl($network['url'], $url, $title, $image),
                'icon' => $network['icon'],
            ];
        }
        return $links;
    }
}
