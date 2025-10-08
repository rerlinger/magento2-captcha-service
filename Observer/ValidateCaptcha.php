<?php
/**
 * Captcha Validation Observer
 * 
 * Original implementation for captcha validation on form submissions
 * 
 * @author Robert Erlinger <robert.erlinger@bitstree.at>
 * @package BitsTree\CaptchaService\Observer
 * @copyright Copyright (c) 2024 BitsTree GmbH (https://www.bitstree.at)
 * @license MIT License
 */

namespace BitsTree\CaptchaService\Observer;

use BitsTree\CaptchaService\Api\CaptchaConfigInterface;
use BitsTree\CaptchaService\Api\CaptchaVerificationInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\App\RequestInterface;
use Psr\Log\LoggerInterface;

class ValidateCaptcha implements ObserverInterface
{
    /**
     * Form field name for captcha solution
     */
    private const CAPTCHA_FIELD = 'frc-captcha-solution';

    /**
     * @var CaptchaConfigInterface
     */
    private $config;

    /**
     * @var CaptchaVerificationInterface
     */
    private $verification;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * Constructor
     * 
     * @param CaptchaConfigInterface $config
     * @param CaptchaVerificationInterface $verification
     * @param LoggerInterface $logger
     */
    public function __construct(
        CaptchaConfigInterface $config,
        CaptchaVerificationInterface $verification,
        LoggerInterface $logger
    ) {
        $this->config = $config;
        $this->verification = $verification;
        $this->logger = $logger;
    }

    /**
     * @inheritDoc
     */
    public function execute(Observer $observer)
    {
        /** @var RequestInterface $request */
        $request = $observer->getEvent()->getData('request') 
                   ?? $observer->getEvent()->getData('controller_action')->getRequest();
        
        $area = $this->getAreaFromObserver($observer);
        
        if (!$this->shouldValidate($area, $request)) {
            return;
        }

        $this->validateCaptchaSolution($request);
    }

    /**
     * Check if captcha validation should be performed
     * 
     * @param string $area
     * @param RequestInterface $request
     * @return bool
     */
    private function shouldValidate(string $area, RequestInterface $request): bool
    {
        // Skip validation for non-POST requests
        if (!$request->isPost()) {
            return false;
        }

        // Check if captcha is enabled for this area
        if (!$this->config->isEnabled($area)) {
            return false;
        }

        // Skip if no site key configured
        if (empty($this->config->getSiteKey())) {
            $this->logger->warning('Captcha validation skipped: Site key not configured');
            return false;
        }

        return true;
    }

    /**
     * Validate captcha solution from request
     * 
     * @param RequestInterface $request
     * @throws LocalizedException
     */
    private function validateCaptchaSolution(RequestInterface $request): void
    {
        $solution = $request->getPostValue(self::CAPTCHA_FIELD);
        
        if (empty($solution)) {
            throw new LocalizedException(
                __('Please complete the security verification.')
            );
        }

        try {
            $isValid = $this->verification->verify($solution);
            
            if (!$isValid) {
                throw new LocalizedException(
                    __('Security verification failed. Please try again.')
                );
            }
            
            $this->logger->info('Captcha validation successful');
            
        } catch (\Exception $e) {
            $this->logger->error('Captcha validation error: ' . $e->getMessage());
            
            throw new LocalizedException(
                __('Security verification failed. Please try again.')
            );
        }
    }

    /**
     * Get area identifier from observer event
     * 
     * @param Observer $observer
     * @return string
     */
    private function getAreaFromObserver(Observer $observer): string
    {
        // Try to get area from event data
        $area = $observer->getEvent()->getData('area');
        if ($area) {
            return $area;
        }

        // Try to determine from controller action
        $controllerAction = $observer->getEvent()->getData('controller_action');
        if ($controllerAction) {
            $actionName = $controllerAction->getRequest()->getActionName();
            $controllerName = $controllerAction->getRequest()->getControllerName();
            
            // Map controller/action to areas
            return $this->mapControllerToArea($controllerName, $actionName);
        }

        // Default fallback
        return 'contact_form';
    }

    /**
     * Map controller/action to configuration area
     * 
     * @param string $controller
     * @param string $action
     * @return string
     */
    private function mapControllerToArea(string $controller, string $action): string
    {
        // Handle controller/action combinations
        $controllerActionKey = $controller . '_' . $action;
        
        // Direct controller/action mappings
        $directMappings = [
            'index_index' => 'contact_index_index',
            'newsletter_manage' => 'newsletter',
            'product_send' => 'send_friend',
            'index_index' => 'checkout_index_index',
            'auth_login' => 'adminhtml_auth_login',
            'auth_forgotpassword' => 'adminhtml_auth_forgotpassword'
        ];
        
        if (isset($directMappings[$controllerActionKey])) {
            return $directMappings[$controllerActionKey];
        }
        
        // Controller-based mappings
        $controllerMappings = [
            'contact' => 'contact_index_index',
            'newsletter' => 'newsletter',
            'account' => $this->getAccountArea($action),
            'review' => 'product_review',
            'sendfriend' => 'send_friend',
            'checkout' => 'checkout_index_index',
            'payflowpro' => 'paypal_payflowpro'
        ];

        return $controllerMappings[$controller] ?? 'contact_index_index';
    }
    
    /**
     * Get area for account controller based on action
     * 
     * @param string $action
     * @return string
     */
    private function getAccountArea(string $action): string
    {
        switch ($action) {
            case 'loginPost':
                return 'customer_login';
            case 'createPost':
                return 'customer_registration';
            case 'editPost':
                return 'customer_account_edit';
            case 'forgotPasswordPost':
                return 'password_reset';
            default:
                return 'customer_login';
        }
    }
}