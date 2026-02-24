<?php

namespace App\Controller;


use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FirstController 
{
    #[Route(path:"/hello",name:"greeting")]
    public function hello(): Response{
        $html = <<<HTML
    <html>
        <head>
        </head>
        <body>
            <h1>Hello world</h1>
        </body>
    </html>
    HTML;
        return new Response($html);
    }
}
