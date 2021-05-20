<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\sourceFund; 
use App\occupationIndustry; 
use App\occupationPosition; 
use Illuminate\Support\Facades\DB;
use Validator;

class SourceIndustryOccupationController extends Controller
{
    public $successStatus = 200;

    public function get_all_data() {
        $others = (object) array();  
        $others->id = '';
        $others->title = 'Others';
        $sourceFund = sourceFund::select('id','title')->get();
        $occupationIndustry = occupationIndustry::select('id','title')->get();
        $occupationPosition = occupationPosition::select('id','title')->get();
        $sourceFund->push($others); 
        $occupationIndustry->push($others); 
        $occupationPosition->push($others); 
        $all_data = ['source_fund'=>$sourceFund,'industries'=>$occupationIndustry,'positions'=>$occupationPosition];
       return response()->json(
           [
               'success'=>1,
               'message'=>"",                
               'response' => $all_data
           ],             
           $this-> successStatus
       ); 
    }

    public function get_all_data_web() {
        $sourceFund = sourceFund::select('id','title')->get();
        $occupationIndustry = occupationIndustry::select('id','title')->get();
        $occupationPosition = occupationPosition::select('id','title')->get();
        $all_data = ['source_fund'=>$sourceFund,'industries'=>$occupationIndustry,'positions'=>$occupationPosition];
       return response()->json(
           [
               'success'=>1,
               'message'=>"",                
               'response' => $all_data
           ],             
           $this-> successStatus
       ); 
    }

    public function add_source_fund(Request $request){
        $validator = Validator::make($request->all(), [  
            'title' => 'required',  
        ]);
        if ($validator->fails()) { 
            $errors = json_decode($validator->errors());
                    return response()->json(['success'=>1,'message'=>$errors->title[0],'error'=>$validator->errors()], $this-> successStatus);            
                }   
        $post = array(
            'title' =>$request->title
        );
        $result = sourceFund::where('title', $request->title)->first();
        if(!$result){
            $sourceFund =  sourceFund::create($post); 
            unset($sourceFund['created_at']);
            unset($sourceFund['updated_at']);
            return response()->json(['success'=>1,'message'=>"New Item added to Source of Funds list.",'response'=>$sourceFund], $this-> successStatus);
        }else{
            return response()->json(['success'=>0,'message'=>"Record already exist.",'response'=>''], $this-> successStatus);
        } 
    }

    public function add_industry(Request $request){
        $validator = Validator::make($request->all(), [  
            'title' => 'required',  
        ]);
        if ($validator->fails()) { 
            $errors = json_decode($validator->errors());
                    return response()->json(['success'=>1,'message'=>$errors->title[0],'error'=>$validator->errors()], $this-> successStatus);            
                }   
        $data = array(
            'title' =>$request->title
        );
        $result = occupationIndustry::where('title', $request->title)->first();
        if(!$result){
            $occupationIndustry =  occupationIndustry::create($data); 
            unset($occupationIndustry['created_at']);
            unset($occupationIndustry['updated_at']);
            return response()->json(['success'=>1,'message'=>"New Item added to Occupation Industry list.",'response'=>$request->all()], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Record already exist.",'response'=>''], $this-> successStatus);
        } 
    }

    public function add_position(Request $request){
        $validator = Validator::make($request->all(), [  
            'title' => 'required',  
        ]);
        if ($validator->fails()) { 
            $errors = json_decode($validator->errors());
                    return response()->json(['success'=>1,'message'=>$errors->title[0],'error'=>$validator->errors()], $this-> successStatus);            
                }  
        $data = array(
            'title' =>$request->title
        );
        $result = occupationPosition::where('title', $request->title)->first();
        if(!$result){
            $occupationPosition =  occupationPosition::create($data); 
            unset($occupationPosition['created_at']);
            unset($occupationPosition['updated_at']);
            return response()->json(['success'=>1,'message'=>"New Item added to Occupation Position list.",'response'=>$occupationPosition], $this-> successStatus); 
        }else{
            return response()->json(['success'=>0,'message'=>"Record already exist.",'response'=>''], $this-> successStatus);
        } 
    }

}
