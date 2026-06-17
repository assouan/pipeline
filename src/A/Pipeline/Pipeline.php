<?php

declare(strict_types=1);

namespace A\Pipeline;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class Pipeline implements RequestHandlerInterface
{
    use PipelineTrait;

    public function __construct(protected RequestHandlerInterface $handler)
    {
    }

    public function handle(ServerRequestInterface $request) : ResponseInterface
    {
        $handler = $this->handler;

        foreach (array_reverse($this->middlewares) as $middleware)
        {
            $handler = new class($middleware, $handler) implements RequestHandlerInterface
            {
                public function __construct(
                    private MiddlewareInterface $middleware,
                    private RequestHandlerInterface $handler,
                ) {
                }

                public function handle(ServerRequestInterface $request) : ResponseInterface
                {
                    return $this->middleware->process($request, $this->handler);
                }
            };
        }

        return $handler->handle($request);
    }
}
