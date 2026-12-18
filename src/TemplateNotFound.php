<?php

declare(strict_types=1);

namespace Epsilon\Lbb\Template\Contract;

final class TemplateNotFound extends \RuntimeException implements TemplateException
{
    public static function named(string $template): self
    {
        return new self('Template not found: '.$template);
    }
}
