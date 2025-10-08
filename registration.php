<?php
/**
 * BitsTree CaptchaService Module Registration
 * 
 * Original implementation for Friendly Captcha integration
 * 
 * @author Robert Erlinger <robert.erlinger@bitstree.at>
 * @package BitsTree\CaptchaService
 * @copyright Copyright (c) 2024 BitsTree GmbH (https://www.bitstree.at)
 * @license MIT License
 */

use Magento\Framework\Component\ComponentRegistrar;

ComponentRegistrar::register(
    ComponentRegistrar::MODULE,
    'BitsTree_CaptchaService',
    __DIR__
);