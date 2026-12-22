<?php

namespace App\Http\Responses;

use App\Http\Responses\Concerns\RedirectsToCurrentTeam;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Responses\RedirectAsIntended as FortifyRedirectAsIntended;
use Symfony\Component\HttpFoundation\Response;

class RedirectAsIntended extends FortifyRedirectAsIntended
{
    use RedirectsToCurrentTeam;

    public function toResponse($request): Response
    {
        return redirect()->intended($this->redirectPathForCurrentTeam($request, Fortify::redirects($this->name)));
    }
}
