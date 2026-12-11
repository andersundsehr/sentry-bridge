<?php

declare(strict_types=1);

namespace AUS\SentryBridge\Factory;

use AUS\SentryAsync\Factory\EntryFactory;
use AUS\SentryAsync\Queue\FileQueue;
use TYPO3\CMS\Core\Configuration\Exception\ExtensionConfigurationExtensionNotConfiguredException;
use TYPO3\CMS\Core\Configuration\Exception\ExtensionConfigurationPathDoesNotExistException;
use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Utility\PathUtility;

class FileQueueFactory
{
    public const DEFAULT_DIRECTORY = 'var/andersundsehr/sentry-async/';

    public function __invoke(
        ExtensionConfiguration $extensionConfiguration,
        EntryFactory $entryFactory
    ): FileQueue {
        try {
            $settings = (array)$extensionConfiguration->get('sentry_bridge');
        } catch (ExtensionConfigurationExtensionNotConfiguredException | ExtensionConfigurationPathDoesNotExistException) {
            $settings = [];
        }

        return new FileQueue(
            (int)($settings['limit'] ?? 100),
            (bool)($settings['compress'] ?? false),
            self::resolveDirectory((string)($settings['directory'] ?? '')),
            $entryFactory
        );
    }

    /**
     * A relative directory is relative to the project path, not to the working directory:
     * web requests write the queue, CLI calls (cron) flush it, and they run in different working directories.
     */
    public static function resolveDirectory(string $directory): string
    {
        if ($directory === '') {
            $directory = self::DEFAULT_DIRECTORY;
        }

        if (!PathUtility::isAbsolutePath($directory)) {
            $directory = Environment::getProjectPath() . DIRECTORY_SEPARATOR . $directory;
        }

        return $directory;
    }
}
