<?php

namespace App\Service;

use App\Entity\SoftwareVersion;
use App\Repository\SoftwareVersionRepository;

/**
 * Mirrors ConnectedSiteController::softwareDownload (legacy API) behaviour.
 */
final class SoftwareDownloadService
{
    private const PATTERN_ST = '/^CPAA_[0-9]{4}\.[0-9]{2}\.[0-9]{2}(_[A-Z]+)?$/i';

    private const PATTERN_GD = '/^CPAA_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}(_[A-Z]+)?$/i';

    private const PATTERN_LCI_CIC = '/^B_C_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';

    private const PATTERN_LCI_NBT = '/^B_N_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';

    private const PATTERN_LCI_EVO = '/^B_E_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';

    public function __construct(
        private readonly SoftwareVersionRepository $softwareVersionRepository,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function resolve(?string $version, ?string $mcuVersion, ?string $hwVersion): array
    {
        if ('' === (string) $version) {
            return ['msg' => 'Version is required'];
        }

        if ('' === (string) $hwVersion) {
            return ['msg' => 'HW Version is required'];
        }

        $hwVersionBool = false;
        $stBool = false;
        $gdBool = false;
        $isLCI = false;
        $lciHwType = '';

        if (1 === preg_match(self::PATTERN_ST, $hwVersion)) {
            $hwVersionBool = true;
            $stBool = true;
        }

        if (1 === preg_match(self::PATTERN_GD, $hwVersion)) {
            $hwVersionBool = true;
            $gdBool = true;
        }

        if (1 === preg_match(self::PATTERN_LCI_CIC, $hwVersion)) {
            $hwVersionBool = true;
            $isLCI = true;
            $lciHwType = 'CIC';
            $stBool = true;
        } elseif (1 === preg_match(self::PATTERN_LCI_NBT, $hwVersion)) {
            $hwVersionBool = true;
            $isLCI = true;
            $lciHwType = 'NBT';
            $gdBool = true;
        } elseif (1 === preg_match(self::PATTERN_LCI_EVO, $hwVersion)) {
            $hwVersionBool = true;
            $isLCI = true;
            $lciHwType = 'EVO';
            $gdBool = true;
        }

        if (!$hwVersionBool) {
            return ['msg' => 'There was a problem identifying your software. Contact us for help.'];
        }

        $version = (string) $version;
        if (str_starts_with($version, 'v') || str_starts_with($version, 'V')) {
            $version = substr($version, 1);
        }

        $response = [];
        foreach ($this->softwareVersionRepository->findAllOrderedBySortOrder() as $row) {
            if (0 !== strcasecmp($row->getSystemVersionAlt(), $version)) {
                continue;
            }

            $isLCIEntry = str_starts_with($row->getName(), 'LCI');

            if ($isLCI !== $isLCIEntry) {
                continue;
            }

            if ($isLCI && false === stripos($row->getName(), $lciHwType)) {
                continue;
            }

            if ($row->isLatest()) {
                $response = ['versionExist' => true, 'msg' => 'Your system is upto date!', 'link' => '', 'st' => '', 'gd' => ''];
            } else {
                $stLink = '';
                $gdLink = '';
                if ($stBool) {
                    $stLink = (string) ($row->getSt() ?? '');
                }

                if ($gdBool) {
                    $gdLink = (string) ($row->getGd() ?? '');
                }

                $latestMsg = $isLCI ? 'v3.4.4' : 'v3.3.7';
                $response = [
                    'versionExist' => true,
                    'msg' => 'The latest version of software is '.$latestMsg.' ',
                    'link' => (string) ($row->getLink() ?? ''),
                    'st' => $stLink,
                    'gd' => $gdLink,
                ];
            }

            break;
        }

        if ([] !== $response) {
            return $response;
        }

        return ['versionExist' => false, 'msg' => 'There was a problem identifying your software. Contact us for help.', 'link' => '', 'st' => '', 'gd' => ''];
    }
}
