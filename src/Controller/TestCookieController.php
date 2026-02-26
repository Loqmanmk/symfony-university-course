<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;

final class TestCookieController extends AbstractController
{
    #[Route('/', name: 'app_test_cookie')]
    public function index(): Response
    {
        $response = $this->render('test_cookie/index.html.twig', [
            'controller_name' => 'TestCookieController',
        ]);
        $response->headers->setCookie(Cookie::create(
            'my_cookie',
                'random value',
                new \DateTime('+1 day')
            ),
        );
        return $response;
    }
    #[Route('/get', name: 'app_get_cookie')]
    public function getCookie(Request $request): Response
        {
        $cookies = $request->cookies->all();

        dd($cookies);
    }
}
