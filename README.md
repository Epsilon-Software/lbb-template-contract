# lbb-template-contract

The definition of the **template engine** LBB: the interfaces every
implementation honours. It holds no implementation.

| Interface | Role |
|---|---|
| `TemplateEngine` | The facade application code uses: `render($template, $data)`, `exists($template)` |
| `TemplateDriver` | One template language behind the facade (PHP, Twig, Smarty, ...) |
| `TemplateException` | Implemented by `TemplateNotFound` and `RenderFailed` |

Implementations: `lbb-template` (the facade and a plain PHP driver),
`lbb-template-twig`, `lbb-template-smarty`.

Requires PHP 8.2+. MIT licence.
