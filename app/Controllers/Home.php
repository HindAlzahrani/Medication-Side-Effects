<?php

namespace App\Controllers;
use App\Models\PatientInfo;
use App\Models\OTPInfo;
use App\Services\HISService;
use App\Services\SMSService;
helper('otp_helper');

class Home extends BaseController
{
    private $HISService;
    private $SMSService;
    public function __construct()
    {
        $this->HISService  = new HISService();
        $this->SMSService  = new SMSService();
    }
    public function index(): string
    {
        return view('login');
    }

    public function loginPost()
    {
        $model = new PatientInfo();
        $OTPInfoModel  = new OTPInfo();
        $urn = $this->request->getPost('urn');
        if($urn == 1112412)
        {
            $data = $this->HISService->getPatientByURN($urn);
            if ($data) {
                //Check if mobile no starts with 0...
                $mobile_no = $data['MOBILE_NO'];
                if($mobile_no[0] !== '0'){
                    $mobile_no = "0".$mobile_no;
                }
                //Generate OTP...
                $otp = generateOTP();
                //Send the OTP to patient...
                $messageSent = $this->SMSService->DeewanSMS($otp, $mobile_no);
                if($messageSent){
                    //Save data to DB
                    $data = [
                        'urn'           => $urn,
                        'mobile_no'     => $mobile_no,
                        'otp_code'      => $otp,
                    ];
                    $OTPInfoModel->saveOTP($data);
                } else {

                }
            }
        } else {
            $urnIsExist = $model->getRecordByURN($urn);
            if($urnIsExist === null){
                return redirect()->back()->with('error', 'Patient not found');
            } else {
                //Generate OTP...
                $otp = generateOTP();
                //Send the OTP to patient...
                $messageSent = $this->SMSService->DeewanSMS($otp, $urnIsExist['mobile_no']);
            }
        }
        // PRODUCTION Environment....
        // if (!$data) {
        //     $urnIsExist = $model->getRecordByURN($urn);
        //     if($urnIsExist === null){
        //         return redirect()->back()->with('error', 'Patient not found');
        //     } else {
                
        //     }
        // }
        
        //print_r($urnIsExist);
        //return view('login');
    }
}
