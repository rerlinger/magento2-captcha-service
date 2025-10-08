# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-10-08

### Added

#### Core Features
- **Original Friendly Captcha integration** for Magento 2
- **Complete API interface layer** with `CaptchaConfigInterface` and `CaptchaVerificationInterface`
- **Secure configuration management** with encrypted secret key storage
- **Multi-language support** with 12 supported languages (EN, DE, ES, FR, IT, JA, KO, NL, PL, PT, RU, ZH)
- **Multiple theme support** (Light, Dark, Auto)

#### Form Integration
- **Automatic integration** for standard Magento forms:
  - Customer login (`customer_account_login`)
  - Customer registration (`customer_account_create`) 
  - Password reset (`customer_account_forgotpassword`)
  - Customer account edit (`customer_account_edit`)
  - Contact form (`contact_index_index`)
  - Product reviews (`product_review`)
  - Newsletter subscription (`newsletter`)
  - Send to friend (`send_friend`)
  - Checkout process (`checkout_index_index`)
  - PayPal PayflowPro (`paypal_payflowpro`)

#### Admin Features
- **Admin panel integration** for:
  - Admin login (`adminhtml_auth_login`)
  - Admin forgot password (`adminhtml_auth_forgotpassword`)
- **Comprehensive admin configuration** at Stores → Configuration → BitsTree → Captcha Service
- **Granular area control** - Enable/disable captcha per form type
- **Configuration validation** and error handling

#### Technical Features
- **Server-side verification** with Friendly Captcha API
- **Event-driven validation** using Magento observer pattern
- **Responsive widget design** with custom CSS
- **JavaScript integration** with RequireJS
- **Error handling and logging** 
- **Layout XML configuration** for easy customization
- **PSR-compliant interfaces** for extensibility

#### Developer Experience
- **Clean API design** following Magento best practices
- **Comprehensive documentation** with usage examples
- **Unit test foundation** (structure ready for tests)
- **Dependency injection** integration
- **Code comments** and inline documentation
- **MIT License** for open source usage

### Architecture

#### Interface-Based Design
- `CaptchaConfigInterface` - Configuration management
- `CaptchaVerificationInterface` - Verification services
- Clean separation of concerns between configuration and verification

#### Original Implementation
- Built from scratch based on official Friendly Captcha documentation
- No derivative code or copyright concerns
- Follows Magento 2 coding standards and best practices
- Optimized for performance and security

### Security

#### Privacy-First Approach
- **GDPR/CCPA compliant** - No user tracking
- **Encrypted configuration** - Secret keys stored securely
- **Server-side validation** - No client-side bypass possible
- **Rate limiting** handled by Friendly Captcha service
- **CSRF protection** integrated with Magento tokens

### Compatibility

#### Requirements
- **Magento**: 2.4.0 or higher
- **PHP**: 7.4 or higher
- **Friendly Captcha Account**: Required for API keys

#### Browser Support
- Modern browsers supporting ES6 modules
- Fallback support for older browsers via nomodule scripts
- Mobile responsive design

[1.0.0]: https://github.com/bitstree/magento2-captcha-service/releases/tag/v1.0.0