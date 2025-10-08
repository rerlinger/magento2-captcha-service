<?php
/**
 * Captcha Configuration Interface
 * 
 * Defines configuration methods for captcha services
 * 
 * @author Robert Erlinger <robert.erlinger@bitstree.at>
 * @package BitsTree\CaptchaService\Api
 * @copyright Copyright (c) 2024 BitsTree GmbH (https://www.bitstree.at)
 * @license MIT License
 */

namespace BitsTree\CaptchaService\Api;

interface CaptchaConfigInterface
{
    /**
     * Get the public site key for frontend widget
     * 
     * @param string|null $scope
     * @param int|null $scopeId
     * @return string|null
     */
    public function getSiteKey(?string $scope = null, ?int $scopeId = null): ?string;

    /**
     * Get the private secret key for backend verification
     * 
     * @param string|null $scope
     * @param int|null $scopeId
     * @return string|null
     */
    public function getSecretKey(?string $scope = null, ?int $scopeId = null): ?string;

    /**
     * Check if captcha is enabled for a specific area
     * 
     * @param string $area
     * @param string|null $scope
     * @param int|null $scopeId
     * @return bool
     */
    public function isEnabled(string $area, ?string $scope = null, ?int $scopeId = null): bool;

    /**
     * Get the API endpoint URL for verification
     * 
     * @return string
     */
    public function getApiEndpoint(): string;

    /**
     * Get widget theme setting
     * 
     * @param string|null $scope
     * @param int|null $scopeId
     * @return string
     */
    public function getTheme(?string $scope = null, ?int $scopeId = null): string;

    /**
     * Get widget language setting
     * 
     * @param string|null $scope
     * @param int|null $scopeId
     * @return string
     */
    public function getLanguage(?string $scope = null, ?int $scopeId = null): string;
}