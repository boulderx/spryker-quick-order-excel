<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace BoulderX\Yves\QuickOrderPage\File\Parser\UploadedFile\ExcelType;

use BoulderX\Yves\QuickOrderPage\File\Parser\UploadedFile\UploadedFileExcelTypeSanitizerInterface;
use Generated\Shared\Transfer\MessageTransfer;
use Generated\Shared\Transfer\QuickOrderItemTransfer;
use PhpOffice\PhpSpreadsheet\IOFactory;
use SprykerShop\Yves\QuickOrderPage\File\Parser\UploadedFile\UploadedFileTypeParserInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class UploadedFileExcelTypeParser implements UploadedFileTypeParserInterface
{
    protected const EXCEL_SKU_COLUMN_NAME = 'concrete_sku';

    protected const EXCEL_QUANTITY_COLUMN_NAME = 'quantity';

    protected const MESSAGE_TYPE_ERROR = 'error';

    protected const ERROR_MESSAGE_QUANTITY_INVALID = 'quick-order.errors.quantity-invalid';

    public function __construct(
        protected UploadedFileExcelTypeSanitizerInterface $uploadedFileExcelTypeSanitizer,
    ) {
    }

    /**
     * @param \Symfony\Component\HttpFoundation\File\UploadedFile $file
     *
     * @return array<\Generated\Shared\Transfer\QuickOrderItemTransfer>
     */
    public function parse(UploadedFile $file): array
    {
        $quickOrderItemTransfers = [];
        $rows = $this->getUploadOrderRows($file);

        if (!isset($rows[0][0])) {
            return $quickOrderItemTransfers;
        }

        $excelHeader = array_flip($rows[0]);
        $skuKey = array_search(self::EXCEL_SKU_COLUMN_NAME, array_keys($excelHeader), true);
        $quantityKey = array_search(self::EXCEL_QUANTITY_COLUMN_NAME, array_keys($excelHeader), true);

        unset($rows[0]);

        foreach ($rows as $row) {
            if (empty($row[$skuKey]) || !isset($row[$quantityKey]) || $row[$quantityKey] <= 0) {
                continue;
            }

            $quickOrderItemTransfer = (new QuickOrderItemTransfer())->setSku($row[$skuKey]);
            $sanitizeQuantity = $this->uploadedFileExcelTypeSanitizer->sanitizeQuantity($row[$quantityKey]);

            if ($sanitizeQuantity !== $row[$quantityKey]) {
                $row[$quantityKey] = $sanitizeQuantity;
                $quickOrderItemTransfer->addMessage((new MessageTransfer())
                    ->setType(self::MESSAGE_TYPE_ERROR)
                    ->setValue(self::ERROR_MESSAGE_QUANTITY_INVALID));
            }

            $quickOrderItemTransfer->setQuantity($row[$quantityKey]);
            $quickOrderItemTransfers[] = $quickOrderItemTransfer;
        }

        return $quickOrderItemTransfers;
    }

    protected function getUploadOrderRows(UploadedFile $uploadedOrder): array
    {
        $spreadsheet = IOFactory::load($uploadedOrder->getPathname());
        $sheet = $spreadsheet->getActiveSheet();

        return $sheet->toArray();
    }
}
