<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace BoulderX\Yves\QuickOrderPage\File\Parser\UploadedFile\ExcelType;

use BoulderX\Yves\QuickOrderPage\File\Parser\UploadedFile\UploadedFileExcelTypeSanitizerInterface;

class UploadedFileExcelTypeSanitizer implements UploadedFileExcelTypeSanitizerInterface
{
    /**
     * @param mixed $value
     */
    public function sanitizeQuantity($value): mixed
    {
        if (!$value || $value < 1) {
            return 1;
        }

        return $value;
    }
}
