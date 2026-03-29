<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CarplaySoftwareDownloadController extends AbstractController
{
    #[Route('/carplay/software-download', name: 'carplay_software_download', methods: ['GET'])]
    public function index(
        #[Autowire('%env(SHOP_URL)%')]
        string $shopUrl,
    ): Response {
        return $this->render('carplay/software_download.html.twig', [
            'shop_url' => $shopUrl,
        ]);
    }
}
