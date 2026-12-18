<?php

declare(strict_types=1);

namespace Epsilon\Lbb\Template\Contract;

/**
 * One template language (plain PHP, Twig, Smarty ...) behind the engine.
 *
 * A driver renders one file, already found by the engine, with its data.
 * It must not echo, and must turn its own errors into RenderFailed.
 */
interface TemplateDriver
{
    /**
     * File extension this driver renders, without the dot (e.g. "twig").
     */
    public function extension(): string;

    /**
     * @param string               $file Full path of an existing template file
     * @param array<string, mixed> $data
     * @param string[]             $paths The engine's template folders, for
     *                                    engines that resolve includes themselves
     * @throws RenderFailed
     */
    public function render(string $file, array $data, array $paths): string;
}
