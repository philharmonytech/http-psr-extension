<?php

declare(strict_types=1);

namespace Philharmony\Http\PsrExtension;

use Psr\Http\Message\UploadedFileInterface;

interface UploadedFileFullPathInterface extends UploadedFileInterface
{
    /**
     * Retrieve the full path.
     *
     * This value does not always contain a real directory structure,
     * and cannot be trusted.
     *
     * Implementations SHOULD return the value stored in the "full_path" key of
     * the file in the $_FILES array.
     *
     * @return string|null The full path sent by the client or null if none
     *     was provided.
     */
    public function getFullPath(): ?string;
}
