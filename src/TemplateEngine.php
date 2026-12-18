<?php

declare(strict_types=1);

namespace Epsilon\Lbb\Template\Contract;

/**
 * The template engine: the only way application code renders templates.
 *
 * A template is named without its file extension ("blog/post"); the engine
 * decides which file and which driver render it.
 *
 * Behaviour:
 * - render() returns the whole output as a string and never echoes;
 * - the same name and data always give the same output (no hidden state);
 * - render() of a name for which exists() is false throws TemplateNotFound;
 * - any failure inside a template is thrown as RenderFailed, with the
 *   original exception as its previous one.
 */
interface TemplateEngine
{
    /**
     * @param array<string, mixed> $data The template's only input
     * @throws TemplateNotFound
     * @throws RenderFailed
     */
    public function render(string $template, array $data = []): string;

    public function exists(string $template): bool;
}
