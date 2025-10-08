# BitsTree Captcha Service

🔒 **Original Privacy-First Captcha Solution for Magento 2**

A completely original implementation providing Friendly Captcha integration for Magento 2, built from scratch following official Friendly Captcha documentation and Magento best practices.

## ✨ Features

- 🏗️ **Original Implementation** - Built from scratch, no derivative code
- 🔒 **Privacy-First** - GDPR/CCPA compliant captcha solution
- 🎯 **Magento Native** - Deep integration with Magento 2 architecture
- 🛡️ **Secure** - Server-side validation with encrypted configuration
- 🎨 **Customizable** - Multiple themes and language support
- 📱 **Responsive** - Mobile-friendly widget design
- ⚡ **Performance** - Optimized loading and minimal impact
- 🔧 **Extensible** - Clean API interfaces for custom integrations

## 📋 Requirements

- **Magento**: 2.4.0 or higher
- **PHP**: 7.4 or higher
- **Friendly Captcha Account**: [Sign up here](https://friendlycaptcha.com/signup)

## 🚀 Installation

### Method 1: Manual Installation

```bash
# Create module directory
mkdir -p app/code/BitsTree/CaptchaService

# Copy module files (or clone repository)
# ... copy all module files to the directory ...

# Enable module
php bin/magento module:enable BitsTree_CaptchaService
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento cache:clean
```

### Method 2: Composer Installation

```bash
composer require bitstree/magento2-captcha-service
php bin/magento module:enable BitsTree_CaptchaService
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento cache:clean
```

## ⚙️ Configuration

### 1. Get Friendly Captcha API Keys

1. Sign up at [Friendly Captcha](https://friendlycaptcha.com/signup)
2. Create a new application
3. Note your **Site Key** (public) and **Secret Key** (private)

### 2. Configure in Magento Admin

1. Go to **Stores** → **Configuration**
2. Navigate to **BitsTree** → **Captcha Service**
3. Configure the following sections:

#### General Configuration
- **Site Key**: Your public site key from Friendly Captcha
- **Secret Key**: Your private secret key (encrypted automatically)

#### Widget Appearance
- **Theme**: Choose Light, Dark, or Auto
- **Language**: Select widget language

#### Enable for Areas
- **Contact Form**: Enable captcha for contact forms
- **Newsletter**: Enable for newsletter subscriptions
- **Customer Login**: Enable for customer login
- **Customer Registration**: Enable for new account creation
- **Password Reset**: Enable for password reset requests

## 🎯 Usage

### Automatic Integration

The module automatically integrates with standard Magento forms when enabled:

- Contact forms
- Newsletter subscriptions  
- Customer login/registration
- Password reset forms

### Manual Integration

For custom forms, use the widget block:

```xml
<!-- In your layout XML -->
<block class="BitsTree\CaptchaService\Block\Widget" 
       name="captcha.widget" 
       template="BitsTree_CaptchaService::widget.phtml">
    <arguments>
        <argument name="area" xsi:type="string">custom_form</argument>
        <argument name="callback" xsi:type="string">onCaptchaComplete</argument>
    </arguments>
</block>
```

```php
// In your controller validation
use BitsTree\CaptchaService\Api\CaptchaVerificationInterface;

public function __construct(
    CaptchaVerificationInterface $captchaVerification
) {
    $this->captchaVerification = $captchaVerification;
}

public function execute()
{
    $solution = $this->getRequest()->getPostValue('frc-captcha-solution');
    
    if (!$this->captchaVerification->verify($solution)) {
        throw new LocalizedException(__('Captcha verification failed'));
    }
    
    // Continue with form processing...
}
```

### JavaScript Events

Listen to captcha events in your custom JavaScript:

```javascript
require(['jquery'], function($) {
    $(document).on('captcha:completed', function(event, solution) {
        console.log('Captcha completed with solution:', solution);
        // Enable form submission or perform custom logic
    });
    
    $(document).on('captcha:error', function(event, error) {
        console.log('Captcha error:', error);
        // Handle error state
    });
    
    $(document).on('captcha:expired', function(event) {
        console.log('Captcha expired');
        // Handle expiration
    });
});
```

## 🏗️ Architecture

### Core Components

```
BitsTree/CaptchaService/
├── Api/                           # Public interfaces
│   ├── CaptchaConfigInterface     # Configuration methods
│   └── CaptchaVerificationInterface # Verification methods
├── Model/                         # Business logic
│   ├── Config                     # Configuration implementation
│   ├── Verification               # Verification service
│   └── Config/Source/             # Admin option sources
├── Block/                         # Presentation layer
│   └── Widget                     # Frontend widget block
├── Observer/                      # Event listeners
│   └── ValidateCaptcha           # Form validation observer
└── view/frontend/                 # Frontend assets
    ├── templates/widget.phtml     # Widget template
    ├── web/js/widget.js          # JavaScript component
    └── web/css/widget.css        # Styling
```

### API Interfaces

#### CaptchaConfigInterface
```php
interface CaptchaConfigInterface
{
    public function getSiteKey(): ?string;
    public function getSecretKey(): ?string;
    public function isEnabled(string $area): bool;
    public function getApiEndpoint(): string;
    public function getTheme(): string;
    public function getLanguage(): string;
}
```

#### CaptchaVerificationInterface
```php
interface CaptchaVerificationInterface
{
    public function verify(string $solution): bool;
    public function getVerificationDetails(string $solution): array;
    public function isServiceAvailable(): bool;
}
```

## 🔧 Customization

### Custom Themes

Create custom CSS for widget styling:

```css
/* Custom theme example */
.captcha-widget-container.custom-theme .frc-captcha {
    border: 2px solid #your-color;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
```

### Custom Validation Areas

Add validation for custom forms:

```xml
<!-- etc/frontend/events.xml -->
<event name="controller_action_predispatch_your_controller_action">
    <observer name="bitstree_captcha_custom_form" 
              instance="BitsTree\CaptchaService\Observer\ValidateCaptcha" />
</event>
```

```xml
<!-- etc/adminhtml/system.xml -->
<field id="custom_form" translate="label" type="select" sortOrder="60" 
       showInDefault="1" showInWebsite="1" showInStore="1">
    <label>Custom Form</label>
    <source_model>Magento\Config\Model\Config\Source\Yesno</source_model>
</field>
```

## 🔍 Troubleshooting

### Common Issues

**Widget not loading**
- Check site key configuration
- Verify network connectivity to unpkg.com
- Check browser console for JavaScript errors

**Validation failing**  
- Verify secret key is correct
- Check server can reach api.friendlycaptcha.com
- Review logs: `var/log/system.log`

**Configuration not saving**
- Clear cache: `php bin/magento cache:clean`
- Check admin permissions for BitsTree_CaptchaService::config

### Debug Mode

Enable debug logging:

```php
// Add to your local development
$logger = $objectManager->get(\Psr\Log\LoggerInterface::class);
$logger->debug('Captcha debug info', ['data' => $debugData]);
```

## 🔒 Security

- ✅ **Encrypted Configuration** - Secret keys stored encrypted
- ✅ **Server-Side Validation** - All solutions verified on backend  
- ✅ **No Client Bypass** - Frontend cannot skip validation
- ✅ **Rate Limiting** - Handled by Friendly Captcha service
- ✅ **CSRF Protection** - Integrated with Magento's CSRF tokens

## 📄 License

MIT License - see [LICENSE](LICENSE) file for details.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/amazing-feature`
3. Commit changes: `git commit -m 'Add amazing feature'`
4. Push to branch: `git push origin feature/amazing-feature`
5. Open a Pull Request

### Development Guidelines

- Follow Magento coding standards
- Add unit tests for new features
- Update documentation for API changes
- Maintain backward compatibility

## 📊 Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history.

## 📞 Support

- **Issues**: [GitHub Issues](https://github.com/bitstree/magento2-captcha-service/issues)
- **Email**: robert.erlinger@bitstree.at
- **Website**: [https://www.bitstree.at](https://www.bitstree.at)

---

**Built with ❤️ by BitsTree GmbH**

*This is an original implementation created from scratch based on Friendly Captcha's official documentation and Magento development best practices.*