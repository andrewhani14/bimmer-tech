<?php

namespace App\Controller\Api;

use App\Service\SoftwareDownloadService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class CarplaySoftwareController extends AbstractController
{
    public function __construct(
        private readonly SoftwareDownloadService $softwareDownloadService,
    ) {
    }

    #[Route('/api2/carplay/software/version', name: 'api_carplay_software_version', methods: ['POST'])]
    public function softwareVersion(Request $request): JsonResponse
    {
        $version = $this->getParam($request, 'version');
        $mcuVersion = $this->getParam($request, 'mcuVersion');
        $hwVersion = $this->getParam($request, 'hwVersion');

        $payload = $this->softwareDownloadService->resolve($version, $mcuVersion, $hwVersion);

        return new JsonResponse($payload, 200);
    }

    private function getParam(Request $request, string $key): mixed
    {
        $v = $request->request->get($key);
        if (null !== $v && '' !== $v) {
            return $v;
        }

        $content = $request->getContent();
        if ('' === $content) {
            return null;
        }

        $data = json_decode($content, true);
        if (!\is_array($data)) {
            return null;
        }

        return $data[$key] ?? null;
    }
}
