<?php

namespace App\Services;

class SMSService
{
    function DeewanSMS($message, $mobile_no)
    {
		$curl = curl_init();
		curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
		curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

		curl_setopt_array($curl, [
			CURLOPT_URL => "https://apis.deewan.sa/sms/v1/messages",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => json_encode([
                'senderName' => 'KAMC',
                'messageType' => 'text',
                'messageText' => $message,
                'recipients' => $mobile_no
			]),
			CURLOPT_HTTPHEADER => [
                "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ0b2tlbiI6IjliNjk1M2YyNjJlYTk3M2I5N2NlN2FjOTk5ZDc1MDcxODk4YWE0Mzc2YzQ1ZjMyNTIyOWM1ODFjN2QzMmFiYmFmNjc4Yjg2MWQ1MjI3MDE3NWMyYmNmZjdkN2UwYWNjMzVmY2M3OGIzYTc5ODU2YmZjZGZhN2U4M2YzNjlhMmZkNzg4MzYyNjE1ZGIwMDBmYjZiYTYyMmRkN2Y0NmQxZmIiLCJpYXQiOjE3NzkyMTAxOTUsImV4cCI6MzM1NzA5MDE5NX0.gXf_Z2LcPIITdQ2HSA-AUgrIkoa5laIwgts6yX6vflE",
                "accept: application/json",
                "content-type: application/json"
			],
		]);

		$response = curl_exec($curl);		
		$err = curl_error($curl);
		curl_close($curl);
        $path = WRITEPATH . 'deewansmslog.txt';
        if (!file_exists($path)) { file_put_contents($path, ''); }
		if ($err) {
			$error = json_decode($err, true);
			$error["mobileNo"] = $mobile_no;
			$err_with_mobile = json_encode($error);
			error_log($err_with_mobile."\n", 3, 'deewansmslog.txt');
			return FALSE;
		} else {
			$data = json_decode($response, true);
			$data["mobileNo"] = $mobile_no;
			$response_with_mobile = json_encode($data);
			error_log($response_with_mobile."\n", 3, 'deewansmslog.txt');
			return TRUE;
		}
	}
}