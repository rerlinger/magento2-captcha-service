<?php
/**
 * Captcha Verification Interface
 * 
 * Defines methods for captcha solution verification
 * 
 * @author Robert Erlinger <robert.erlinger@bitstree.at>
 * @package BitsTree\CaptchaService\Api
 * @copyright Copyright (c) 2024 BitsTree GmbH (https://www.bitstree.at)
 * @license MIT License
 */

namespace BitsTree\CaptchaService\Api;

interface CaptchaVerificationInterface
{
    /**
     * Verify a captcha solution
     * 
     * @param string $solution The captcha solution token
     * @param string|null $siteKey Optional site key for verification
     * @return bool True if verification successful, false otherwise
     * @throws \Exception If verification request fails
     */
    public function verify(string $solution, ?string $siteKey = null): bool;

    /**
     * Get detailed verification result
     * 
     * @param string $solution The captcha solution token
     * @param string|null $siteKey Optional site key for verification
     * @return array Detailed verification response
     * @throws \Exception If verification request fails
     */
    public function getVerificationDetails(string $solution, ?string $siteKey = null): array;

    /**
     * Check if verification service is available
     * 
     * @return bool True if service is reachable, false otherwise
     */
    public function isServiceAvailable(): bool;
}