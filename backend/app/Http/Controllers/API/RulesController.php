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
            return response()->json(['status'=>'success','response' => $rules], $this-> successStatus); 
        
    } 

    public function addRule(Request $request) 
    { 
        $validator = Validator::make($request->all(), [  
            'title' => 'required',  
            'name' =>'required' ,
            'value' =>'required' 
        ]);
        if ($validator->fails()) { 
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }                 
                $input = $request->all(); 
              
               $rules =  Rules::create($input);                
            return response()->json(['status'=>'success','response'=>"Rule created successfully!",], $this-> successStatus); 
        
    } 

    public function editRule($id) 
    { 
        $rule = Rules::where('id',$id)
            ->get()->first();
        if($rule){
            return response()->json(['status'=>'success','response' => $rule], $this-> successStatus); 
        }else{
            return response()->json(['status'=>'error','error'=>'Invalid rule id.'], 401); 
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
                    return response()->json(['status'=>'error','error'=>$validator->errors()], 401);            
                }                 
                $input = $request->all(); 
              
               $rules =  Rules::where('id',$request->id)->update($input);             
            return response()->json(['status'=>'success','response'=>"Rule updated successfully!",], $this-> successStatus); 
        
    }
}
