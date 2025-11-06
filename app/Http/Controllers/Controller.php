<?php

namespace App\Http\Controllers;

abstract class Controller
{
    // Додаємо підтримку middleware
    public function middleware($middleware, array $options = [])
    {
        foreach ((array) $middleware as $m) {
            $this->middleware[] = [
                'middleware' => $m,
                'options' => &$options,
            ];
        }

        return new class($this, $options) {
            public function __construct(protected $controller, protected $options) {}

            public function only($methods)
            {
                $this->options['only'] = is_array($methods) ? $methods : func_get_args();
                return $this;
            }

            public function except($methods)
            {
                $this->options['except'] = is_array($methods) ? $methods : func_get_args();
                return $this;
            }
        };
    }

    public function getMiddleware()
    {
        return $this->middleware ?? [];
    }
}
