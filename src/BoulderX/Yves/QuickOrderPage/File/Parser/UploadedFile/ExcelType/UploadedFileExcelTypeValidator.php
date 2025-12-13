<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace BoulderX\Yves\QuickOrderPage\File\Parser\UploadedFile\ExcelType;

use PhpOffice\PhpSpreadsheet\IOFactory;
use SprykerShop\Yves\QuickOrderPage\File\Parser\UploadedFile\UploadedFileTypeValidatorInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class UploadedFileExcelTypeValidator implements UploadedFileTypeValidatorInterface
{
    protected const EXCEL_SKU_COLUMN_NAME = 'concrete_sku';

    protected const EXCEL_QUANTITY_COLUMN_NAME = 'quantity';

    public function isValidRowCount(UploadedFile $file, int $rowCountLimit): bool
    {
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        return $rowCountLimit >= count($rows);
    }

    public function validateFormat(UploadedFile $file): bool
    {
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        if (count($rows) <= 1) {
            return false;
        }

        $headers = $rows[0];

        if (
            !in_array(self::EXCEL_SKU_COLUMN_NAME, $headers, true)
            || !in_array(self::EXCEL_QUANTITY_COLUMN_NAME, $headers, true)
        ) {
            return false;
        }

        return true;
    }
}
