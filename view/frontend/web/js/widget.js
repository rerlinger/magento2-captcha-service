/**
 * Captcha Widget JavaScript
 * 
 * Original implementation for Friendly Captcha widget initialization
 * Based on Friendly Captcha official documentation
 * 
 * @author Robert Erlinger <robert.erlinger@bitstree.at>
 * @package BitsTree\CaptchaService
 * @copyright Copyright (c) 2024 BitsTree GmbH (https://www.bitstree.at)
 * @license MIT License
 */

define([
    'jquery'
], function($) {
    'use strict';

    /**
     * Captcha Widget Constructor
     */
    function CaptchaWidget(options) {
        this.options = $.extend({
            containerId: '',
            widgetId: '',
            config: {},
            libraryUrl: 'https://unpkg.com/friendly-challenge@0.9.12/widget.min.js',
            moduleLibraryUrl: 'https://unpkg.com/friendly-challenge@0.9.12/widget.module.min.js'
        }, options);

        this.container = $('#' + this.options.containerId);
        this.widget = $('#' + this.options.widgetId);
        this.form = this.container.closest('form');
        this.submitButton = this.form.find('button[type="submit"], input[type="submit"]');
        
        this.init();
    }

    CaptchaWidget.prototype = {
        /**
         * Initialize widget
         */
        init: function() {
            this.loadLibrary()
                .then(() => this.initializeWidget())
                .catch((error) => this.handleError(error));
        },

        /**
         * Load Friendly Captcha library
         */
        loadLibrary: function() {
            return new Promise((resolve, reject) => {
                // Check if library is already loaded
                if (typeof window.friendlyChallenge !== 'undefined') {
                    resolve();
                    return;
                }

                // Load module version for modern browsers
                if (this.supportsModules()) {
                    this.loadScript(this.options.moduleLibraryUrl, 'module')
                        .then(resolve)
                        .catch(() => this.loadFallback().then(resolve).catch(reject));
                } else {
                    // Load regular version for older browsers
                    this.loadFallback().then(resolve).catch(reject);
                }
            });
        },

        /**
         * Check if browser supports ES modules
         */
        supportsModules: function() {
            const script = document.createElement('script');
            return 'noModule' in script;
        },

        /**
         * Load module script
         */
        loadScript: function(url, type) {
            return new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.onload = resolve;
                script.onerror = reject;
                script.src = url;
                
                if (type === 'module') {
                    script.type = 'module';
                } else {
                    script.setAttribute('nomodule', '');
                }
                
                document.head.appendChild(script);
            });
        },

        /**
         * Load fallback script for older browsers
         */
        loadFallback: function() {
            return this.loadScript(this.options.libraryUrl);
        },

        /**
         * Initialize the captcha widget
         */
        initializeWidget: function() {
            if (!window.friendlyChallenge) {
                throw new Error('Friendly Captcha library not loaded');
            }

            const widgetElement = this.widget.get(0);
            if (!widgetElement) {
                throw new Error('Widget element not found');
            }

            // Disable submit button initially
            this.setSubmitButtonState(false);

            // Initialize widget with callbacks
            this.widgetInstance = new window.friendlyChallenge.WidgetInstance(widgetElement, {
                doneCallback: (solution) => this.onCaptchaComplete(solution),
                errorCallback: (error) => this.onCaptchaError(error),
                expiredCallback: () => this.onCaptchaExpired()
            });

            console.log('Captcha widget initialized successfully');
        },

        /**
         * Handle captcha completion
         */
        onCaptchaComplete: function(solution) {
            console.log('Captcha completed successfully');
            this.setSubmitButtonState(true);
            
            // Call custom callback if provided
            if (typeof window[this.options.config.callback] === 'function') {
                window[this.options.config.callback](solution);
            }

            // Trigger custom event
            this.container.trigger('captcha:completed', [solution]);
        },

        /**
         * Handle captcha error
         */
        onCaptchaError: function(error) {
            console.error('Captcha error:', error);
            this.setSubmitButtonState(false);
            
            // Trigger custom event
            this.container.trigger('captcha:error', [error]);
        },

        /**
         * Handle captcha expiration
         */
        onCaptchaExpired: function() {
            console.warn('Captcha expired');
            this.setSubmitButtonState(false);
            
            // Trigger custom event
            this.container.trigger('captcha:expired');
        },

        /**
         * Set submit button state
         */
        setSubmitButtonState: function(enabled) {
            if (this.submitButton.length) {
                this.submitButton.prop('disabled', !enabled);
            }
        },

        /**
         * Reset captcha widget
         */
        reset: function() {
            if (this.widgetInstance && typeof this.widgetInstance.reset === 'function') {
                this.widgetInstance.reset();
                this.setSubmitButtonState(false);
            }
        },

        /**
         * Handle initialization errors
         */
        handleError: function(error) {
            console.error('Failed to initialize captcha widget:', error);
            
            // Show error message to user
            this.showErrorMessage('Failed to load security verification. Please refresh the page.');
            
            // Trigger error event
            this.container.trigger('captcha:initError', [error]);
        },

        /**
         * Show error message
         */
        showErrorMessage: function(message) {
            const errorDiv = $('<div class="captcha-error message error">')
                .text(message)
                .insertAfter(this.container);
            
            // Auto-hide after 5 seconds
            setTimeout(() => errorDiv.fadeOut(), 5000);
        }
    };

    return CaptchaWidget;
});