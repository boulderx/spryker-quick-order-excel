<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace BoulderX\Yves\QuickOrderPage\Plugin\QuickOrderPage;

use Spryker\Yves\Kernel\AbstractPlugin;
use SprykerShop\Yves\QuickOrderPageExtension\Dependency\Plugin\QuickOrderUploadedFileValidatorStrategyPluginInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * @method \Pyz\Yves\QuickOrderPage\QuickOrderPageFactory getFactory()
 */
class QuickOrderExcelUploadedFileValidatorStrategyPlugin extends AbstractPlugin implements QuickOrderUploadedFileValidatorStrategyPluginInterface
{
    /**
     * {@inheritDoc}
     * - Returns true if the provided mime type matches the expected mime type.
     *
     * @api
     *
     * @param \Symfony\Component\HttpFoundation\File\UploadedFile $file
     *
     * @return bool
     */
    public function isApplicable(UploadedFile $file): bool
    {
        $allowedCsvFileMimeTypes = $this->getFactory()->getModuleConfig()->getAllowedCsvFileMimeTypes();

        return in_array($file->getClientMimeType(), $allowedCsvFileMimeTypes, true);
    }

    /**
     * {@inheritDoc}
     * - Returns false if less than 1 row was provided (header row).
     * - Returns false if mandatory columns are not present based by header row.
     *
     * @api
     *
     * @param \Symfony\Component\HttpFoundation\File\UploadedFile $file
     *
     * @return bool
     */
    public function isValidFormat(UploadedFile $file): bool
    {
        return $this->getFactory()
            ->createUploadedFileExcelTypeValidator()
            ->validateFormat($file);
    }

    /**
     * {@inheritDoc}
     *
     * @api
     *
     * @param \Symfony\Component\HttpFoundation\File\UploadedFile $file
     * @param int $rowCountLimit
     *
     * @return bool
     */
    public function isValidRowCount(UploadedFile $file, int $rowCountLimit): bool
    {
        return $this->getFactory()
            ->createUploadedFileCsvTypeValidator()
            ->isValidRowCount($file, $rowCountLimit);
    }
}
