<?php

declare(strict_types=1);

namespace Philharmony\Http\PsrExtension;

use Psr\Http\Message\UploadedFileFactoryInterface;
use Psr\Http\Message\UploadedFileInterface;

interface UploadedFileFactoryFromFileInterface extends UploadedFileFactoryInterface
{
    /**
     * Create a new uploaded file from file.
     *
     * If a size is not provided it will be determined by checking the size of
     * the file.
     *
     * @see http://php.net/manual/features.file-upload.post-method.php
     * @see http://php.net/manual/features.file-upload.errors.php
     *
     * @param string $file file path
     * @param int|null $size in bytes
     * @param int $error PHP file upload error
     * @param string|null $clientFilename Filename as provided by the client, if any.
     * @param string|null $clientMediaType Media type as provided by the client, if any.
     * @oaram string|null $fullPath The full path. PHP 8.1+ support
     *
     * @return UploadedFileInterface
     *
     * @throws \InvalidArgumentException If the file path empty.
     */
    public function createUploadedFileFromFile(
        string $file,
        ?int $size = null,
        int $error = \UPLOAD_ERR_OK,
        ?string $clientFilename = null,
        ?string $clientMediaType = null,
        ?string $fullPath = null
    ): UploadedFileInterface;
}
