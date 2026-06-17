<?php

declare(strict_types=1);

namespace A\Pipeline;

use Psr\Http\Server\MiddlewareInterface;

trait PipelineTrait
{
    protected array $middlewares = [];

    public function pipe(MiddlewareInterface ...$middlewares) : static
    {
        array_push($this->middlewares, ...$middlewares);

        return $this;
    }
}
