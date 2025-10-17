# Brayne AI Autocontent for Elementor

[![Version](https://img.shields.io/badge/version-1.1-blue.svg)](https://github.com/braynedigi/Brayne-AI-Autocontent-for-Elementor)
[![WordPress](https://img.shields.io/badge/WordPress-5.7%2B-brightgreen.svg)](https://wordpress.org/)
[![License](https://img.shields.io/badge/license-GPL--2.0%2B-red.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

An awesome WordPress plugin that allows you to automatically generate pertinent and SEO-optimized content directly from Elementor using OpenAI's powerful AI technology.

## Description

Brayne AI Autocontent for Elementor seamlessly integrates OpenAI's advanced language models with Elementor, enabling you to generate high-quality, SEO-optimized content automatically. Perfect for content creators, marketers, and web developers who want to streamline their content creation workflow.

## Features

- 🤖 **AI-Powered Content Generation** - Leverage OpenAI's cutting-edge AI technology
- 🎯 **SEO Optimized** - Generate content that's optimized for search engines
- 🎨 **Elementor Integration** - Works seamlessly with Elementor page builder
- 🌍 **Multi-Language Support** - Generate content in 20+ languages including:
  - English, French, German, Spanish, Italian
  - Dutch, Portuguese, Polish, Russian
  - Japanese, Chinese, Korean, Arabic, Hindi
  - Indonesian, Swedish, Danish, Finnish, Norwegian, Romanian, Turkish
- ⚙️ **Customizable Parameters** - Fine-tune AI behavior with advanced settings:
  - Temperature control
  - Max tokens configuration
  - Frequency penalty adjustment
  - Presence penalty adjustment

## Requirements

- WordPress 5.7 or higher
- Elementor page builder
- PHP 7.2 or higher
- OpenAI API key

## Installation

1. Download the plugin files
2. Upload the `elementorAutoContent` folder to the `/wp-content/plugins/` directory
3. Activate the plugin through the 'Plugins' menu in WordPress
4. Navigate to Settings → A.I Autocontent
5. Enter your OpenAI API key
6. Configure your preferred settings

## Configuration

### Getting Your OpenAI API Key

1. Visit [OpenAI API Keys](https://beta.openai.com/account/api-keys)
2. Sign in or create an account
3. Generate a new API key
4. Copy the key and paste it in the plugin settings

### Settings Overview

**OpenAI API Key** (Required)
- Your unique API key from OpenAI

**Temperature** (Default: 0.7)
- Controls randomness in content generation
- Range: 0.0 to 1.0
- Higher values = more creative/risky output
- Lower values = more focused/deterministic output

**Max Tokens** (Default: 2048)
- Maximum number of tokens to generate
- Controls the length of generated content
- 1 token ≈ 4 characters

**Frequency Penalty** (Default: 0)
- Range: -2.0 to 2.0
- Positive values reduce repetition of the same phrases
- Helps create more diverse content

**Presence Penalty** (Default: 0)
- Range: -2.0 to 2.0
- Positive values encourage the AI to explore new topics
- Helps create more varied content

**Language**
- Select your preferred output language
- Content will be generated in the chosen language

## Usage

1. Open Elementor editor on any page or post
2. Use the AI Autocontent widget/feature
3. The plugin will generate relevant content based on your OpenAI settings
4. Edit and refine as needed

## File Structure

```
elementorAutoContent/
├── aace.php                 # Main plugin file
├── assets/
│   ├── css/
│   │   ├── aace_admin.css          # Admin styles
│   │   └── aace_admin.min.css      # Minified admin styles
│   └── js/
│       ├── aace_frontend.js        # Frontend scripts
│       └── aace_frontend.min.js    # Minified frontend scripts
├── includes/
│   ├── aace_admin.php       # Admin interface and settings
│   └── aace_core.php        # Core plugin functionality
└── languages/
    ├── aace.mo             # Translation binary
    ├── aace.po             # Translation source
    └── aace.pot            # Translation template
```

## Changelog

### Version 1.1
- Enhanced AI content generation
- Improved settings interface
- Updated for WordPress 6.5 compatibility
- Bug fixes and performance improvements

### Version 1.0.0
- Initial release
- OpenAI integration
- Multi-language support
- Elementor integration

## Support

For support, feature requests, or bug reports:
- Visit: [Brayne Digital](https://braynedigital.com)
- Create an issue on GitHub

## Author

**Isaac Ameyaw (Brayne Digital)**
- Website: [braynedigital.com](https://braynedigital.com)
- GitHub: [@braynedigi](https://github.com/braynedigi)

## License

This plugin is licensed under the GPL v2 or later.

```
This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.
```

## Privacy & Data

This plugin sends content requests to OpenAI's API. Please review:
- [OpenAI Privacy Policy](https://openai.com/privacy)
- [OpenAI Terms of Use](https://openai.com/terms)

Ensure you comply with data protection regulations (GDPR, CCPA, etc.) when using AI-generated content.

## Credits

Built with ❤️ by [Brayne Digital](https://braynedigital.com)

Powered by [OpenAI](https://openai.com)

