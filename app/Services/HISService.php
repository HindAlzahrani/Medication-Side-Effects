<?php

namespace App\Services;

class HISService
{
    private string $apiUrl = 'http://webservices04.kamc.med.sa/trakcare/api/PatientFile';

    public function getPatientByURN(string $urn): ?array
    {
        if (empty($urn)) return null;

        $url = $this->apiUrl . '?URN=' . urlencode($urn);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if (!$response) {
            log_message('error', "WebService Error: $error");
            return null;
        }

        $data = json_decode($response, true);
        return $data[0] ?: null;
    }

}
