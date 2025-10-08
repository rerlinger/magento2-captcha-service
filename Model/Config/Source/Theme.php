<?php
/**
 * Theme Source Model
 * 
 * Provides theme options for captcha widget
 * 
 * @author Robert Erlinger <robert.erlinger@bitstree.at>
 * @package BitsTree\CaptchaService\Model\Config\Source
 * @copyright Copyright (c) 2024 BitsTree GmbH (https://www.bitstree.at)
 * @license MIT License
 */

namespace BitsTree\CaptchaService\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Theme implements OptionSourceInterface
{
    /**
     * Available themes based on Friendly Captcha documentation
     */
    private const THEMES = [
        'light' => 'Light',
        'dark' => 'Dark',
        'auto' => 'Auto (follows system preference)'
    ];

    /**
     * @inheritDoc
     */
    public function toOptionArray(): array
    {
        $options = [];
        foreach (self::THEMES as $value => $label) {
            $options[] = [
                'value' => $value,
                'label' => __($label)
            ];
        }
        return $options;
    }
}