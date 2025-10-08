<?php
/**
 * Captcha Widget Block
 * 
 * Frontend block for rendering captcha widget
 * 
 * @author Robert Erlinger <robert.erlinger@bitstree.at>
 * @package BitsTree\CaptchaService\Block
 * @copyright Copyright (c) 2024 BitsTree GmbH (https://www.bitstree.at)
 * @license MIT License
 */

namespace BitsTree\CaptchaService\Block;

use BitsTree\CaptchaService\Api\CaptchaConfigInterface;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

class Widget extends Template
{
    /**
     * @var CaptchaConfigInterface
     */
    private $config;

    /**
     * Constructor
     * 
     * @param Context $context
     * @param CaptchaConfigInterface $config
     * @param array $data
     */
    public function __construct(
        Context $context,
        CaptchaConfigInterface $config,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->config = $config;
    }

    /**
     * Get site key for widget
     * 
     * @return string|null
     */
    public function getSiteKey(): ?string
    {
        return $this->config->getSiteKey();
    }

    /**
     * Get widget theme
     * 
     * @return string
     */
    public function getTheme(): string
    {
        return $this->config->getTheme();
    }

    /**
     * Get widget language
     * 
     * @return string
     */
    public function getLanguage(): string
    {
        return $this->config->getLanguage();
    }

    /**
     * Check if captcha should be displayed
     * 
     * @return bool
     */
    public function shouldDisplay(): bool
    {
        $area = $this->getData('form_area') ?: $this->getData('area') ?: 'contact_form';
        return $this->config->isEnabled($area) && !empty($this->getSiteKey());
    }

    /**
     * Get unique widget ID
     * 
     * @return string
     */
    public function getWidgetId(): string
    {
        return 'captcha-widget-' . uniqid();
    }

    /**
     * Get JavaScript configuration
     * 
     * @return array
     */
    public function getWidgetConfig(): array
    {
        return [
            'sitekey' => $this->getSiteKey(),
            'theme' => $this->getTheme(),
            'lang' => $this->getLanguage(),
            'callback' => $this->getData('callback') ?: 'captchaCompleted'
        ];
    }
}