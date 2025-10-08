<?php
/**
 * Captcha Configuration Model
 * 
 * Original implementation for captcha configuration management
 * 
 * @author Robert Erlinger <robert.erlinger@bitstree.at>
 * @package BitsTree\CaptchaService\Model
 * @copyright Copyright (c) 2024 BitsTree GmbH (https://www.bitstree.at)
 * @license MIT License
 */

namespace BitsTree\CaptchaService\Model;

use BitsTree\CaptchaService\Api\CaptchaConfigInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config implements CaptchaConfigInterface
{
    /**
     * Configuration paths
     */
    private const XML_PATH_SITE_KEY = 'bitstree_captcha/general/site_key';
    private const XML_PATH_SECRET_KEY = 'bitstree_captcha/general/secret_key';
    private const XML_PATH_FRONTEND_ENABLED = 'bitstree_captcha/frontend_areas/%s';
    private const XML_PATH_ADMIN_ENABLED = 'bitstree_captcha/admin_areas/%s';
    private const XML_PATH_THEME = 'bitstree_captcha/appearance/theme';
    private const XML_PATH_LANGUAGE = 'bitstree_captcha/appearance/language';
    
    /**
     * Default API endpoint for Friendly Captcha
     */
    private const API_ENDPOINT = 'https://api.friendlycaptcha.com/api/v1/siteverify';

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * Constructor
     * 
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * @inheritDoc
     */
    public function getSiteKey(?string $scope = null, ?int $scopeId = null): ?string
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_SITE_KEY,
            $scope ?? ScopeInterface::SCOPE_STORE,
            $scopeId
        );
    }

    /**
     * @inheritDoc
     */
    public function getSecretKey(?string $scope = null, ?int $scopeId = null): ?string
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_SECRET_KEY,
            $scope ?? ScopeInterface::SCOPE_STORE,
            $scopeId
        );
    }

    /**
     * @inheritDoc
     */
    public function isEnabled(string $area, ?string $scope = null, ?int $scopeId = null): bool
    {
        // Determine if this is an admin area
        $isAdminArea = strpos($area, 'adminhtml_') === 0;
        $configPath = sprintf(
            $isAdminArea ? self::XML_PATH_ADMIN_ENABLED : self::XML_PATH_FRONTEND_ENABLED,
            $area
        );
        
        return (bool) $this->scopeConfig->isSetFlag(
            $configPath,
            $scope ?? ScopeInterface::SCOPE_STORE,
            $scopeId
        );
    }

    /**
     * @inheritDoc
     */
    public function getApiEndpoint(): string
    {
        return self::API_ENDPOINT;
    }

    /**
     * @inheritDoc
     */
    public function getTheme(?string $scope = null, ?int $scopeId = null): string
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_THEME,
            $scope ?? ScopeInterface::SCOPE_STORE,
            $scopeId
        ) ?: 'light';
    }

    /**
     * @inheritDoc
     */
    public function getLanguage(?string $scope = null, ?int $scopeId = null): string
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_LANGUAGE,
            $scope ?? ScopeInterface::SCOPE_STORE,
            $scopeId
        ) ?: 'en';
    }
}