# http-psr-extension
![PHP Version](https://img.shields.io/badge/php-%5E8.1-blue)
![PSR](https://img.shields.io/badge/PSR-7%20%7C%2017-orange)
[![Latest Stable Version](https://img.shields.io/github/v/release/philharmonytech/http-psr-extension?label=stable)](https://github.com/philharmonytech/http-psr-extension/releases)
[![Total Downloads](https://img.shields.io/packagist/dt/philharmony/http-psr-extension)](https://packagist.org/packages/philharmony/http-psr-extension)
[![License](https://img.shields.io/packagist/l/philharmony/http-psr-extension)](https://github.com/philharmonytech/http-psr-extension/blob/main/LICENSE)

Optional extensions for PSR-7 and PSR-17 HTTP interfaces

## 📦 Installation

```bash
composer require philharmony/http-psr-extension
```

## 🧠 Overview

This package provides **optional extension interfaces** for PSR-7 and PSR-17.

It does **not replace PSR standards**, but adds additional capabilities that can be detected at runtime.

## ⚙️ Philosophy

- PSR interfaces remain the baseline
- Extensions are optional
- Use `instanceof` for capability detection
- Always provide a fallback to standard PSR behavior

## 🚀 Usage

### Detect extended UploadedFileFactory

```php
use Philharmony\Http\PsrExtension\UploadedFileFactoryFromFileInterface;

if ($factory instanceof UploadedFileFactoryFromFileInterface) {
$file = $factory->createUploadedFileFromFile(
    file: '/tmp/file.txt',
    size: 1024,
    errorStatus: UPLOAD_ERR_OK,
    clientFilename: 'avatar.png',
    clientMediaType: 'image/png',
    fullPath: 'users/avatars/avatar.png' // PHP 8.1+ support   
);
} else {
// fallback to PSR-17
}
```

### Detect full path support

```php
use Philharmony\Http\PsrExtension\UploadedFileFullPathInterface;

if ($uploadedFile instanceof UploadedFileFullPathInterface) {
    $fullPath = $uploadedFile->getFullPath();
} else {
// fallback to PSR-17  
}
```

## 🔌 Compatibility
- Works with any PSR-7 implementation
- Works with any PSR-17 factory
- No runtime dependencies

## 📄 License

This package is open-source and licensed under the MIT License. See the [LICENSE](LICENSE) file for details.

## 🤝 Contributing

Contributions, issues, and feature requests are welcome.

If you find a bug or have an idea for improvement, please open an issue or submit a pull request.

## ⭐ Support

If you find this package useful, please consider giving it a star on GitHub.
It helps the project grow and reach more developers.