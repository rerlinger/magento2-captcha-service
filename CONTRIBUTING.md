# Contributing to BitsTree Captcha Service

Thank you for your interest in contributing to the BitsTree Captcha Service module! We welcome contributions from the community.

## 🤝 How to Contribute

### Reporting Issues

1. **Search existing issues** first to avoid duplicates
2. **Use issue templates** when available
3. **Provide detailed information**:
   - Magento version
   - PHP version
   - Module version
   - Steps to reproduce
   - Expected vs actual behavior
   - Error messages/logs

### Submitting Changes

1. **Fork the repository**
2. **Create a feature branch** from `develop`:
   ```bash
   git checkout -b feature/amazing-feature develop
   ```
3. **Make your changes** following our guidelines
4. **Test thoroughly**
5. **Commit with clear messages**:
   ```bash
   git commit -m "Add amazing feature: brief description"
   ```
6. **Push to your fork**:
   ```bash
   git push origin feature/amazing-feature
   ```
7. **Create a Pull Request** to the `develop` branch

## 📋 Development Guidelines

### Code Standards

- Follow **Magento 2 Coding Standards**
- Use **PSR-4 autoloading**
- Follow **SOLID principles**
- Maintain **backward compatibility**
- Write **self-documenting code**

### PHP Guidelines

```php
<?php
/**
 * Class description
 * 
 * @author Your Name <your.email@example.com>
 * @package BitsTree\CaptchaService
 */

declare(strict_types=1);

namespace BitsTree\CaptchaService\Model;

use BitsTree\CaptchaService\Api\SomeInterface;

class ExampleClass implements SomeInterface
{
    /**
     * @var SomeInterface
     */
    private $dependency;

    /**
     * Constructor
     * 
     * @param SomeInterface $dependency
     */
    public function __construct(SomeInterface $dependency)
    {
        $this->dependency = $dependency;
    }

    /**
     * Method description
     * 
     * @param string $parameter
     * @return bool
     */
    public function doSomething(string $parameter): bool
    {
        // Implementation
        return true;
    }
}
```

### JavaScript Guidelines

```javascript
define([
    'jquery',
    'domReady!'
], function ($) {
    'use strict';

    return {
        /**
         * Initialize component
         * @param {Object} config
         */
        init: function (config) {
            this.config = config;
            this.bindEvents();
        },

        /**
         * Bind event handlers
         */
        bindEvents: function () {
            // Event binding logic
        }
    };
});
```

### Layout XML Guidelines

```xml
<?xml version="1.0"?>
<page xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
      xsi:noNamespaceSchemaLocation="urn:magento:framework:View/Layout/etc/page_configuration.xsd">
    <body>
        <referenceContainer name="content">
            <block class="BitsTree\CaptchaService\Block\Widget"
                   name="captcha.widget"
                   template="BitsTree_CaptchaService::widget.phtml">
                <arguments>
                    <argument name="area" xsi:type="string">custom_form</argument>
                </arguments>
            </block>
        </referenceContainer>
    </body>
</page>
```

## 🧪 Testing

### Manual Testing

1. **Install in clean Magento environment**
2. **Test all configuration options**
3. **Verify form integrations**
4. **Test edge cases and error scenarios**
5. **Check admin functionality**

### Automated Testing

```bash
# Run PHP syntax check
find . -name "*.php" -exec php -l {} \;

# Validate composer.json
composer validate --strict

# Run code style checks (if available)
vendor/bin/phpcs --standard=Magento2 .

# Run mess detector (if available)
vendor/bin/phpmd . text cleancode,codesize,design,naming,unusedcode
```

## 📝 Documentation

### Code Documentation

- **Document all public methods** with PHPDoc
- **Explain complex logic** with inline comments
- **Include parameter types** and return types
- **Document exceptions** that may be thrown

### User Documentation

- Update **README.md** for new features
- Add **configuration examples**
- Include **troubleshooting steps**
- Update **CHANGELOG.md**

## 🏗️ Architecture Guidelines

### Interface Design

- **Create interfaces** for public APIs
- **Use dependency injection** for dependencies
- **Follow single responsibility** principle
- **Avoid tight coupling**

### Configuration

- Use **system.xml** for admin configuration
- Store sensitive data **encrypted**
- Provide **reasonable defaults**
- Use **validation** for user inputs

### Frontend Integration

- Use **RequireJS** for JavaScript modules
- Follow **responsive design** principles
- Ensure **accessibility** compliance
- Minimize **performance impact**

## 🚀 Release Process

### Version Numbering

We follow [Semantic Versioning](https://semver.org/):

- **MAJOR** version for incompatible API changes
- **MINOR** version for backward-compatible functionality
- **PATCH** version for backward-compatible bug fixes

### Release Checklist

- [ ] Update version in `composer.json`
- [ ] Update `CHANGELOG.md`
- [ ] Test on supported Magento versions
- [ ] Create GitHub release
- [ ] Update documentation
- [ ] Notify packagist (if published)

## 💬 Communication

### Questions and Discussions

- **GitHub Discussions** for general questions
- **GitHub Issues** for bug reports and feature requests
- **Email** for private matters: robert.erlinger@bitstree.at

### Code of Conduct

- Be **respectful** and **inclusive**
- **Help others** learn and grow
- **Focus on constructive** feedback
- **Collaborate** effectively

## 🛠️ Development Setup

### Local Environment

```bash
# Clone the repository
git clone https://github.com/bitstree/magento2-captcha-service.git

# Install in Magento instance
mkdir -p app/code/BitsTree/CaptchaService
cp -r magento2-captcha-service/* app/code/BitsTree/CaptchaService/

# Enable module
php bin/magento module:enable BitsTree_CaptchaService
php bin/magento setup:upgrade
php bin/magento setup:di:compile
```

### Required Tools

- **PHP** 7.4+ with required extensions
- **Composer** for dependency management
- **Git** for version control
- **Text editor** with PHP support

## 📄 License

By contributing, you agree that your contributions will be licensed under the MIT License.

---

Thank you for contributing to BitsTree Captcha Service! 🙏