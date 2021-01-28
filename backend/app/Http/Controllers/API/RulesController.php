<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Validator;
use App\Rules; 

class RulesController extends Controller
{
    public $successStatus = 200;

    public function gettAllRules() 
    { 
        $rules = Rules::get();
            return response()->json(['success'=>1,'message'=>"",'response' => $rules], $this-> successStatus); 
        
    } 

    public function addRule(Request $request) 
    { 
        $validator = Validator::make($request->all(), [  
            'title' => 'required',  
            'name' =>'required' ,
            'value' =>'required' 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['success'=>0,'message'=>$validator->errors(),'error'=>$validator->errors()], $this-> successStatus);            
                }                 
                $input = $request->all(); 
              
               $rules =  Rules::create($input);                
            return response()->json(['success'=>1,'message'=>"Rule created successfully!",'response'=>"Rule created successfully!",], $this-> successStatus); 
        
    } 

    public function editRule($id) 
    { 
        $rule = Rules::where('id',$id)
            ->get()->first();
        if($rule){
            return response()->json(['success'=>1,'message'=>"",'response' => $rule], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Invalid rule id",'error'=>'Invalid rule id.'], $this-> successStatus); 
        }
        
    } 

    public function updateRule(Request $request) 
    { 
        $validator = Validator::make($request->all(), [  
            'title' => 'required',  
            'name' =>'required' ,
            'value' =>'required' 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['success'=>0,'message'=>$validator->errors(),'error'=>$validator->errors()], $this-> successStatus);            
                }                 
                $input = $request->all(); 
              
               $rules =  Rules::where('id',$request->id)->update($input);             
            return response()->json(['success'=>1,'message'=>"Rule updated successfully!",'response'=>"Rule updated successfully!",], $this-> successStatus); 
        
    }
}
