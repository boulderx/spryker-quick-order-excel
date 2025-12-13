<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace BoulderX\Yves\QuickOrderPage\Plugin\QuickOrderPage;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Spryker\Yves\Kernel\AbstractPlugin;
use SprykerShop\Yves\QuickOrderPageExtension\Dependency\Plugin\QuickOrderFileTemplateStrategyPluginInterface;

class QuickOrderExcelFileTemplateStrategyPlugin extends AbstractPlugin implements QuickOrderFileTemplateStrategyPluginInterface
{
    protected const EXCEL_SKU_COLUMN_NAME = 'concrete_sku';

    protected const EXCEL_QUANTITY_COLUMN_NAME = 'quantity';

    protected const EXCEL_FILE_MIME_TYPE = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

    protected const EXCEL_FILE_EXTENSION = 'xlsx';

    /**
     * {@inheritDoc}
     * - Returns true if provided file extension matches the expected file extension.
     *
     * @api
     *
     * @param string $fileExtension
     *
     * @return bool
     */
    public function isApplicable(string $fileExtension): bool
    {
        return $fileExtension === $this->getFileExtension();
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return string
     */
    public function getFileExtension(): string
    {
        return self::EXCEL_FILE_EXTENSION;
    }

    /**
     * {@inheritDoc}
     * - Returns template with header row and example rows.
     *
     * @api
     *
     * @return string
     */
    public function generateTemplate(): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers in the first row
        $sheet->setCellValue('A1', self::EXCEL_SKU_COLUMN_NAME);
        $sheet->setCellValue('B1', self::EXCEL_QUANTITY_COLUMN_NAME);

        // Set data in the second row
        $sheet->setCellValue('A2', 'example_sku_1');
        $sheet->setCellValue('B2', '1');

        $sheet->setCellValue('A3', 'example_sku_2');
        $sheet->setCellValue('B3', '2');

        $writer = new Xlsx($spreadsheet);

        ob_start();
        $writer->save('php://output');

        return ob_get_clean();
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @return string
     */
    public function getTemplateMimeType(): string
    {
        return self::EXCEL_FILE_MIME_TYPE;
    }
}
