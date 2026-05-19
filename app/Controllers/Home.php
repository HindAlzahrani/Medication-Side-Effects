<?php

namespace App\Controllers;
use App\Models\PatientInfo;
use App\Services\HISService;
use App\Services\SMSService;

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
        $urn = $this->request->getPost('urn');
        if($urn == 1112412)
        {
            $data = $this->HISService->getPatientByURN($urn);
            print_r($data['MOBILE_NO']);
            //Check if mobile no starts with 0...
            $mobile_no = $data['MOBILE_NO'];
            $messageSent = $this->SMSService->DeewanSMS('4321', '0505523915');
            print_r($messageSent);
        } else {
            $urnIsExist = $model->getRecordByURN($urn);
            if($urnIsExist === null){
                return redirect()->back()->with('error', 'Patient not found');
            } else {
                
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
