<?php


use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Spryker\Yves\Kernel\AbstractPlugin;
use SprykerShop\Yves\QuickOrderPageExtension\Dependency\Plugin\QuickOrderFileTemplateStrategyPluginInterface;

class QuickOrderExcelFileTemplateStrategyPlugin extends AbstractPlugin implements QuickOrderFileTemplateStrategyPluginInterface
{
    /**
     * @var string
     */
    protected const EXCEL_SKU_COLUMN_NAME = 'concrete_sku';

    /**
     * @var string
     */
    protected const EXCEL_QUANTITY_COLUMN_NAME = 'quantity';

    /**
     * @var string
     */
    protected const EXCEL_FILE_MIME_TYPE = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

    /**
     * @var string
     */
    protected const EXCEL_FILE_EXTENSION = 'xlsx';

    public function isApplicable(string $fileExtension): bool
    {
        return $fileExtension === $this->getFileExtension();
    }

    public function getFileExtension(): string
    {
        return self::EXCEL_FILE_EXTENSION;
    }

    public function generateTemplate(): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers in the first row
        $sheet->setCellValue('A1', static::EXCEL_SKU_COLUMN_NAME);
        $sheet->setCellValue('B1', static::EXCEL_QUANTITY_COLUMN_NAME);

        // Set data in the second row
        $sheet->setCellValue('A2', 'example_sku_1');
        $sheet->setCellValue('B2', '1');

        $sheet->setCellValue('A3', 'example_sku_2');
        $sheet->setCellValue('B3', '2');

        // Save the file to a location (e.g., a temporary file or directly to output)
        $writer = new Xlsx($spreadsheet);

        ob_start();
        $writer->save('php://output');
        $content = ob_get_clean();

        return $content;
    }

    public function getTemplateMimeType(): string
    {
        return self::EXCEL_FILE_MIME_TYPE;
    }
}
