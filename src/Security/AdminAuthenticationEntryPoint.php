<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface;

class AdminAuthenticationEntryPoint implements AuthenticationEntryPointInterface
{
    public function __construct(
        private UrlGeneratorInterface $urlGenerator
    ) {}

    public function start(Request $request, ?AuthenticationException $authException = null): Response
    {
        // Si es una ruta de admin, redirigir al login
        if (str_starts_with($request->getPathInfo(), '/admin')) {
            return new RedirectResponse($this->urlGenerator->generate('login'));
        }

        // Para otras rutas, permitir acceso
        return new Response('', Response::HTTP_UNAUTHORIZED);
    }
}
