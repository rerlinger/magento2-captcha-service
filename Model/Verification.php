<?php
/**
 * Captcha Verification Service
 * 
 * Original implementation for captcha solution verification
 * Based on Friendly Captcha official API documentation
 * 
 * @author Robert Erlinger <robert.erlinger@bitstree.at>
 * @package BitsTree\CaptchaService\Model
 * @copyright Copyright (c) 2024 BitsTree GmbH (https://www.bitstree.at)
 * @license MIT License
 */

namespace BitsTree\CaptchaService\Model;

use BitsTree\CaptchaService\Api\CaptchaConfigInterface;
use BitsTree\CaptchaService\Api\CaptchaVerificationInterface;
use Magento\Framework\HTTP\Client\Curl;
use Magento\Framework\Serialize\Serializer\Json;
use Psr\Log\LoggerInterface;

class Verification implements CaptchaVerificationInterface
{
    /**
     * @var CaptchaConfigInterface
     */
    private $config;

    /**
     * @var Curl
     */
    private $httpClient;

    /**
     * @var Json
     */
    private $jsonSerializer;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * Constructor
     * 
     * @param CaptchaConfigInterface $config
     * @param Curl $httpClient
     * @param Json $jsonSerializer
     * @param LoggerInterface $logger
     */
    public function __construct(
        CaptchaConfigInterface $config,
        Curl $httpClient,
        Json $jsonSerializer,
        LoggerInterface $logger
    ) {
        $this->config = $config;
        $this->httpClient = $httpClient;
        $this->jsonSerializer = $jsonSerializer;
        $this->logger = $logger;
    }

    /**
     * @inheritDoc
     */
    public function verify(string $solution, ?string $siteKey = null): bool
    {
        try {
            $result = $this->getVerificationDetails($solution, $siteKey);
            return isset($result['success']) && $result['success'] === true;
        } catch (\Exception $e) {
            $this->logger->error('Captcha verification failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * @inheritDoc
     */
    public function getVerificationDetails(string $solution, ?string $siteKey = null): array
    {
        if (empty($solution)) {
            throw new \InvalidArgumentException('Captcha solution cannot be empty');
        }

        $secretKey = $this->config->getSecretKey();
        if (empty($secretKey)) {
            throw new \Exception('Secret key not configured');
        }

        $siteKey = $siteKey ?: $this->config->getSiteKey();
        if (empty($siteKey)) {
            throw new \Exception('Site key not configured');
        }

        // Prepare verification request according to Friendly Captcha API
        $postData = [
            'solution' => $solution,
            'secret' => $secretKey,
            'sitekey' => $siteKey
        ];

        // Configure HTTP client
        $this->httpClient->setOption(CURLOPT_TIMEOUT, 10);
        $this->httpClient->setOption(CURLOPT_RETURNTRANSFER, true);
        $this->httpClient->addHeader('Content-Type', 'application/x-www-form-urlencoded');

        // Make API request
        $this->httpClient->post($this->config->getApiEndpoint(), $postData);

        $httpCode = $this->httpClient->getStatus();
        $responseBody = $this->httpClient->getBody();

        if ($httpCode !== 200) {
            throw new \Exception(
                sprintf('API request failed with status %d: %s', $httpCode, $responseBody)
            );
        }

        $response = $this->jsonSerializer->unserialize($responseBody);
        
        if (!is_array($response)) {
            throw new \Exception('Invalid API response format');
        }

        return $response;
    }

    /**
     * @inheritDoc
     */
    public function isServiceAvailable(): bool
    {
        try {
            $this->httpClient->setOption(CURLOPT_TIMEOUT, 5);
            $this->httpClient->setOption(CURLOPT_NOBODY, true);
            $this->httpClient->get($this->config->getApiEndpoint());
            
            return $this->httpClient->getStatus() < 500;
        } catch (\Exception $e) {
            $this->logger->warning('Captcha service availability check failed: ' . $e->getMessage());
            return false;
        }
    }
}