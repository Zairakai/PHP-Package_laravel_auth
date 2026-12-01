<?php

declare(strict_types=1);

namespace Zairakai\LaravelAuth\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;
use Laravel\Fortify\Fortify;
use Symfony\Component\HttpFoundation\Response;

/**
 * The response to a logout, in place of the one of Fortify: for a JSON request, an empty response with the status 204;
 * otherwise a redirect to the one set for logout (the root by default).
 */
class LogoutResponse implements LogoutResponseContract
{
    /**
     * @param Request $request
     */
    public function toResponse(mixed $request): Response
    {
        if ($request->wantsJson()) {
            return new JsonResponse([], Response::HTTP_NO_CONTENT);
        }

        return redirect(Fortify::redirects('logout', '/'));
    }
}
