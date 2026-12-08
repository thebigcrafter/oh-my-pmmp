<?php

/*
 * This file is part of oh-my-pmmp.
 *
 * (c) thebigcrafter <hello@thebigcrafter.team>
 *
 * This source file is subject to the GPL-3.0 license that is bundled
 * with this source code in the file LICENSE.
 */

declare(strict_types=1);

namespace thebigcrafter\omp\helpers;

use Closure;
use Exception;
use Generator;
use Phar;
use SOFe\AwaitGenerator\Await;
use Symfony\Component\Filesystem\Exception\IOException;
use Symfony\Component\Filesystem\Filesystem as SymfonyFilesystem;
use Throwable;
use function basename;
use function dirname;
use function file_put_contents;
use function is_file;
use function strlen;
use function unlink;
use const LOCK_EX;

class PharHelper
{
    /**
     * Create a Phar file
     * Returns the number of bytes that were written to the file, or throw an Exception on failure
     */
    public static function create(string $path, string $content) : Generator
    {
        return yield from Await::promise(function (Closure $resolve, Closure $reject) use ($path, $content) {
            $filesystem = new SymfonyFilesystem();
            $temporaryPath = null;
            try {
                $directory = dirname($path);
                $prefix = basename($path);
                $temporaryPath = $filesystem->tempnam($directory, $prefix . ".install-");
                if (@file_put_contents($temporaryPath, $content, LOCK_EX) !== strlen($content)) {
                    throw new Exception("Cannot write the downloaded Phar file");
                }

                try {
                    $filesystem->rename($temporaryPath, $path);
                } catch (IOException $e) {
                    if (!is_file($path)) {
                        throw $e;
                    }

                    $backupPath = $filesystem->tempnam($directory, $prefix . ".backup-");
                    @unlink($backupPath);
                    $filesystem->rename($path, $backupPath);
                    try {
                        $filesystem->rename($temporaryPath, $path);
                    } catch (Throwable $replaceError) {
                        $filesystem->rename($backupPath, $path);
                        throw $replaceError;
                    }

                    @unlink($backupPath);
                }

                $resolve(strlen($content));
            } catch (Throwable $e) {
                $reject($e);
            } finally {
                if ($temporaryPath !== null) {
                    $filesystem->remove($temporaryPath);
                }
            }
        });
    }

    /**
     * <p>Extract the PHAR file</p>
     */
    public static function extract(string $filePath, string $to) : Generator
    {
        return Await::promise(function (Closure $resolve, Closure $reject) use ($to, $filePath) {
            $phar = new Phar($filePath);
            try {
                $phar->extractTo($to);
                $resolve(true);
            } catch (Throwable $e) {
                $reject($e);
            }
        });
    }
}
