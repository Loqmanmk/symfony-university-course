<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
//use Symfony\Component\HttpKernel\Attribute\MapQueryString;
//use App\DTO\Pagination;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use App\DTO\Credentials;

final class DefaultController extends AbstractController
{
    #[Route('/default', name: 'app_default')]
    public function index(#[MapRequestPayload] Credentials $credentials): Response
    {
        dd($credentials);

        return $this->render('default/index.html.twig', [
            'controller_name' => 'DefaultController',
        ]);
    }

    /*
    #[Route('/default', name: 'app_default')]
    public function index(#[MapQueryString] Pagination $pagination): Response
    {
        dump($pagination);

        return $this->render('default/index.html.twig', [
            'controller_name' => 'DefaultController',
        ]);
    }
    */
    /*
    #[Route('/default', name: 'app_default')]
    public function index(Request $requestObject): Response
    {

        // ...

        $page = $requestObject->query->get('page', 1);
        $page = $requestObject->query->getInt('page', 1);

        $clientIpAddress = $requestObject->server->get('REMOTE_ADDR');


        dump($page, $clientIpAddress);

        return $this->render('default/index.html.twig', [
            'controller_name' => 'DefaultController',
        ]);
    }*/

    #[Route('/api', name: 'app_api')]
    public function testapi(Request $requestObject): Response
    {
        // This replicates the teacher's dump exactly
        dd(
            $requestObject->request->all(),   // 1. Shows POST parameters (will be empty for JSON)
            $requestObject->getPayload(),     // 2. Shows the JSON data as an InputBag
            $requestObject->getContent(),     // 3. Shows the raw JSON string
            $requestObject->toArray(),       // 4. Shows the JSON data as a PHP array
        );

        // This part won't be reached because dd() stops the script
        return $this->render('default/index.html.twig', [
            'controller_name' => 'DefaultController',
        ]);
    }

    /*
    public function index(Request $requestObject): Response
    {
        dump($requestObject);

        return $this->render('default/index.html.twig', [
            'controller_name' => 'DefaultController',
        ]);
    }*/

        /*
    public function index(Request $requestObject): Response
    {
        dump($requestObject->query->all(), $requestObject->request->all());

        return $this->render('default/index.html.twig', [
            'controller_name' => 'DefaultController',
        ]);
    }*/
}
