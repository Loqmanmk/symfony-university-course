<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
//use Symfony\Component\HttpFoundation\ResponseHeaderBag;

final class ResponseController extends AbstractController
{
    #[Route('/response', name: 'app_response')]
    public function index(): Response
    {
        return $this->render('response/index.html.twig', [
            'controller_name' => 'ResponseController',
        ]);
    }

    #[Route('/api', name: 'api_response')]
    public function api(): Response
    {
        $cart = [
            'articles' => [
                [
                    'id' => 1,
                    'label' => 'Apple 240W USB-C Charge Cable (2m)',
                    'ordered_item' => [
                        'price' => '29.99',
                        'currency' => 'USD',
                        'quantity' => 1,
                    ],
                ],
                [
                    'id' => 2,
                    'label' => 'SteelSeries APEX Pro TKL Wireless Keyboard',
                    'ordered_item' => [
                        'price' => '161.99',
                        'currency' => 'USD',
                        'quantity' => 1,
                    ],
                ],
            ],
            'order_summary' => [
                'subtotal' => '192.98',
                'currency' => 'USD',
                'estimated_tax' => '13.44',
                'total' => '205.42'
            ],
        ];

        return new JsonResponse(data: $cart, json: false);
    }
    #[Route('/file/download/{fileName}', name: 'app_download')]
    public function downloadPdf(string $fileName): BinaryFileResponse
    {
        $filePath = $this->getParameter('kernel.project_dir') . '/public/files/' . $fileName;

        if (!file_exists($filePath)) {
            throw $this->createNotFoundException('File not found');
        }

        return $this->file($filePath, 'dummy.pdf');
    }
    /*
    #[Route('/file/download/{fileName}', name: 'app_download')]
    public function downloadPdf(string $fileName): BinaryFileResponse
    {
        $filePath = $this->getParameter('kernel.project_dir') 
            . '/public/files/' . $fileName;

        if (!file_exists($filePath)) {
            throw $this->createNotFoundException(
                'Le fichier que vous cherchez est introuvable.'
            );
        }

        return new BinaryFileResponse(
            file: $filePath,
            contentDisposition: ResponseHeaderBag::DISPOSITION_ATTACHMENT
        );
    }*/

    /*
    #[Route('/api', name: 'api_response')]
    public function api(): Response
    {
    return new JsonResponse(data: '{"username": "issam", "phone": "+0123456789"}', json: true);
    }*/
    /*
    #[Route('/api', name: 'api_response')]
    public function api(): Response
    {
        $response = new Response('{"username": "issam", "phone": "+0123456789"}');

        $response->headers->set('Content-Type', 'application/json');
        
        return $response;
    }*/
    /*
    #[Route('/api', name: 'api_response')]
    public function api(): Response
    {
        return new Response('{"username": "loqman", "phone": "+0123456789"}');
    }*/
    /*
    #[Route('/response', name: 'app_response')]
    public function index(): Response
    {
        $response = new Response('<!doctype html><html><body>Hello Best engineers !</body></html>');
        
        return $response;
    }*/
}
