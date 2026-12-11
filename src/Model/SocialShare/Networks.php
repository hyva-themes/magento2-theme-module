<?php
/**
 * Hyvä Themes - https://hyva.io
 * Copyright © Hyvä Themes. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace Hyva\Theme\Model\SocialShare;

/**
 * The share options of the share menu, registered in the "networks" argument in etc/di.xml.
 *
 * Each item has a label, a url with the placeholders {url}, {title} and {image}, an icon (a symbol of
 * Hyva_Theme::svg/social-icons.svg without the "social-" prefix) and a sortOrder.
 */
class Networks
{
    public const PLACEHOLDERS = ['{url}', '{title}', '{image}'];

    private readonly array $networks;

    public function __construct(array $networks = [])
    {
        $this->networks = $networks;
    }

    /**
     * Valid networks in sort order, the label translated.
     *
     * @return array<string, array{label: string, url: string, icon: string}>
     */
    public function getAll(): array
    {
        $networks = array_filter(
            $this->networks,
            static fn($network) => is_array($network) && isset($network['label'], $network['url'])
        );
        uasort(
            $networks,
            static fn(array $a, array $b) => (int) ($a['sortOrder'] ?? 0) <=> (int) ($b['sortOrder'] ?? 0)
        );
        $all = [];
        foreach ($networks as $code => $network) {
            $all[(string) $code] = [
                'label' => (string) __($network['label']),
                'url' => (string) $network['url'],
                'icon' => (string) ($network['icon'] ?? $code),
            ];
        }
        return $all;
    }

    /**
     * Share url of a network, the values url encoded into the placeholders.
     */
    public function buildUrl(string $pattern, string $url, string $title, string $image = ''): string
    {
        return str_replace(
            self::PLACEHOLDERS,
            [rawurlencode($url), rawurlencode($title), rawurlencode($image)],
            $pattern
        );
    }
}
