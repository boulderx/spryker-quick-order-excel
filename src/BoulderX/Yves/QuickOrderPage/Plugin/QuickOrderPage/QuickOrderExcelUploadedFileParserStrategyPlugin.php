<?php


use Pyz\Yves\QuickOrderPage\QuickOrderPageFactory;
use Spryker\Yves\Kernel\AbstractPlugin;
use SprykerShop\Yves\QuickOrderPageExtension\Dependency\Plugin\QuickOrderUploadedFileParserStrategyPluginInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * @method QuickOrderPageFactory getFactory()
 */
class QuickOrderExcelUploadedFileParserStrategyPlugin extends AbstractPlugin implements QuickOrderUploadedFileParserStrategyPluginInterface
{
    public function isApplicable(UploadedFile $file): bool
    {
        $allowedCsvFileMimeTypes = $this->getFactory()->getModuleConfig()->getAllowedCsvFileMimeTypes();

        return in_array($file->getClientMimeType(), $allowedCsvFileMimeTypes, true);
    }

    /**
     * {@inheritDoc}
     * - Expects first row to contain the header.
     *
     * @api
     *
     * @param \Symfony\Component\HttpFoundation\File\UploadedFile $file
     *
     * @return array<\Generated\Shared\Transfer\QuickOrderItemTransfer>
     */
    public function parseFile(UploadedFile $file): array
    {
        return $this->getFactory()
            ->createUploadedFileCsvTypeParser()
            ->parse($file);
    }
}
