<?php

declare(strict_types=1);

namespace Zairakai\LaravelAuth\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Laravel\Fortify\Fortify;
use Symfony\Component\HttpFoundation\Response;

/**
 * The response to a registration, in place of the one of Fortify: for a JSON request, an empty response with the
 * status 201; otherwise a redirect to the URL that the user wanted, or to the one set for register.
 */
class RegisterResponse implements RegisterResponseContract
{
    /**
     * @param Request $request
     */
    public function toResponse(mixed $request): Response
    {
        if ($request->wantsJson()) {
            return new JsonResponse('', Response::HTTP_CREATED);
        }

        return redirect()->intended(Fortify::redirects('register'));
    }
}
