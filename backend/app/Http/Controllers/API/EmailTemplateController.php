<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\EmailTemplate; 
use Illuminate\Support\Facades\Auth; 
use Validator;

class EmailTemplateController extends Controller
{
    public $successStatus = 200;

    /** 
     * details api 
     * 
     * @return \Illuminate\Http\Response 
     */ 
    public function addEmailTemplate(Request $request, EmailTemplate $EmailTemplate) 
    { 
        $validator = Validator::make($request->all(), [  
            'title' => 'required', 
            'subject' => 'required',
            'template_body' => 'required',
        ]);
        if ($validator->fails()) { 
                    return response()->json(['success'=>0,'message'=>$validator->errors(),'error'=>$validator->errors()], $this-> successStatus);            
                }                
                $input = $request->all(); 
                EmailTemplate::create($input); 
        return response()->json(['success'=>1,'message'=>"Email Template created successfully!",'response'=>"Email Template created successfully!",], $this-> successStatus); 
    }

    public function getRecords( Request $request ) {

        $EmailTemplates = EmailTemplate::paginate($request->perPage);
        if ($request->has('status')) {
            $query->where('status', '=', $request->status);
        }       
        // Total Records 
            $countRecords = $EmailTemplates->total();    

        $data =   (object) array();        

        foreach($EmailTemplates as $key=>$value){
            $data->$key = $value;
            $data->$key->action = ''; 
        }

        return response()->json(
            [
                'success'=>1,
                'message'=>"",
                
                'response' => $data,
                'countRecords'=>$countRecords,
            ],             
            $this-> successStatus
        ); 
     }

     public function getEmailTemplate($id) 
    { 
        $EmailTemplate = EmailTemplate::find($id); 
        if($EmailTemplate){
            return response()->json(['success'=>1,'message'=>"",'response' => $EmailTemplate], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Email Template not found.",'error'=>'Email Template not found.'], $this-> successStatus); 
        }
        
    } 

    public function updateEmailTemplate($id, Request $request) 
    { 
        $data = $request->all(); 
        $update =  EmailTemplate::where('id',$id)->update($data);  
        if($update==1){
            return response()->json(['success'=>1,'message'=>"Email Template updated successfully",'response' => "Email Template updated successfully"], $this-> successStatus); 
        }elseif($update==0){
            return response()->json(['success'=>1,'message'=>"Nothing changed.",'response' => "Nothing changed."], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], $this-> successStatus); 
        }
        
    }

    public function deleteEmailTemplate($id) 
    { 
        $EmailTemplate = EmailTemplate::find($id);
        $delete =  $EmailTemplate->delete();
        if($delete){
            return response()->json(['success'=>1,'message'=>"Email Template deleted successfully",'response' => "Email Template deleted successfully"], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Something went wrong.",'error'=>'Something went wrong.'], $this-> successStatus); 
        }
        
    }

}
