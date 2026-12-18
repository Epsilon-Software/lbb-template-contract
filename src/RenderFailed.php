<?php

declare(strict_types=1);

namespace Epsilon\Lbb\Template\Contract;

final class RenderFailed extends \RuntimeException implements TemplateException
{
    public static function in(string $file, \Throwable $previous): self
    {
        return new self('Rendering '.$file.' failed: '.$previous->getMessage(), 0, $previous);
    }
}
