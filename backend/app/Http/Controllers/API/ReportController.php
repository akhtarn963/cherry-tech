<?php

namespace App\Http\Controllers\API;

use App\AssignedCards;
use App\Cards;
use App\Exchangerate;
use App\Exports\ReportExport;
use App\Http\Controllers\Controller;
use App\TopUp;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

//use Log;

class ReportController extends Controller
{
    public $successStatus = 200;
    public $exchangeRate = 1;
    public $encode = '';
    public $key = '';
    public $iv = '';

    public function __construct()
    {
        $this->encode = config('app.enc_data.encode');
        $this->key = config('app.enc_data.key');
        $this->iv = config('app.enc_data.iv');
        $this->exchangeRate = Exchangerate::get()->first()->hkdvalue;
    }

    public function getApiResponse($url, $payload)
    {
        $ch = curl_init($url);
        # Setup request to send json via POST.
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
        # Return response instead of printing.
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        # Send request.
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }

    public function get_reports(Request $request)
    {
        $report_type = $request->report_type;
        $data = '';
        if ($report_type == 'topup') {
            $data = $this->get_top_up_report($request);
        } elseif ($report_type == 'cryptotopup') {
            $data = $this->get_crypto_top_up_report($request);
        } elseif ($report_type == 'spending') {
            $data = $this->get_spending_report($request);
        } elseif ($report_type == 'transfer') {
            $data = $this->get_transfer_report($request);
        } elseif ($report_type == 'all') {
            $data = $this->get_all_transaction_report($request);
        }

        if ($data) {
            return $data;
        } else {
            return response()->json(['success' => 0, 'message' => "No Report found.", 'response' => ''], $this->successStatus);
        }

    }

    public function get_top_up_report(Request $request)
    {
        $user_id = (Auth::User()->user_type != 'super-admin') ? Auth::User()->id : $request->user_id;
        $user_type = Auth::User()->user_type;
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));
        $card_id = $request->card_id;
        $report_by = $request->report_by;
        $filter_by = $request->filter_by;
        $amount = $request->amount;
        $search = $request->search;

        $query = DB::table('top_ups as tu')
            ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')
            ->select('c.card_no', DB::raw("Date(tu.updated_at) as date, DATE_FORMAT(tu.updated_at, '%d %b %Y') as trans_date"), DB::raw("sum(tu.amount) as amount,sum(tu.amount_received) as amount_received,sum(tu.service_charges_value) as service_charges_value"), DB::raw('YEAR(tu.updated_at) year, MONTH(tu.updated_at) month, WEEK(tu.updated_at) week'))
        //->where('tu.user_id', $user_id)
            ->where('tu.status', 'success')
        //->whereBetween('tu.updated_at', [$from_date, $to_date]);
            ->where(DB::raw('Date(tu.updated_at) '), '>=', $from_date)->where(DB::raw('Date(tu.updated_at) '), '<=', $to_date);
        if ($user_type != 'company') {
            $query->where('tu.user_id', $user_id);
        }
        if ($card_id != 'all') {
            $query->where('tu.card_id', $card_id);
        }
        if ($filter_by && $filter_by != '1' && $filter_by != '2' && $filter_by != '3' && $amount) {
            $query->where('tu.amount', $filter_by, $amount);
        } elseif ($filter_by && $filter_by == '1' && $amount) {
            $query->where('tu.amount', '=', $amount);
        } elseif ($filter_by && $filter_by == '2' && $amount) {
            $query->where('tu.amount', '>=', $amount);
        } elseif ($filter_by && $filter_by == '3' && $amount) {
            $query->where('tu.amount', '<=', $amount);
        }
        if ($report_by == 'weekly') {
            $query->groupby('week');
        } elseif ($report_by == 'monthly') {
            $query->groupby('month');
        } elseif ($report_by == 'annually') {
            $query->groupby('year');
        } else {
            $query->groupby('tu.id');
        }
        $data = $query->get();
        $result = array();
        foreach ($data as $key => $val) {
            $result[$key] = $val;
            //$result[$key]->card_no = $val->card_no;
            $result[$key]->amount = strval(round($val->amount, 2));
            $result[$key]->service_charges_value = strval(round($val->service_charges_value, 2));
            $result[$key]->amount_received = strval(round($val->amount_received, 2));
            //$result[$key]->amounthkd = strval(round($val->amount / $this->exchangeRate,2));
            //$result[$key]->amount_received_hkd = strval(round($val->amount_received / $this->exchangeRate,2));
            //$result[$key]->service_charges_value_hkd = strval(round($result[$key]->amounthkd - $result[$key]->amount_received_hkd,2));
            if ($report_by == 'weekly') {
                $result[$key]->trans_date = $this->getStartAndEndDate($val->year, $val->week);
            } elseif ($report_by == 'monthly') {
                $result[$key]->trans_date = date("M Y", strtotime($val->date));
            } elseif ($report_by == 'annually') {
                $result[$key]->trans_date = date("Y", strtotime($val->date));
            }
            unset($result[$key]->date);
            unset($result[$key]->week);
            unset($result[$key]->month);
            unset($result[$key]->year);
        }
        //return $data;
        return response()->json(
            [
                'success' => 1,
                'message' => "",
                'response' => $result,
            ],
            $this->successStatus
        );
    }

    public function get_crypto_top_up_report(Request $request)
    {
        $user_id = (Auth::User()->user_type != 'super-admin') ? Auth::User()->id : $request->user_id;
        $user_type = Auth::User()->user_type;
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));
        $card_id = $request->card_id;
        $report_by = $request->report_by;
        $filter_by = $request->filter_by;
        $amount = $request->amount;
        $search = $request->search;

        $query = DB::table('top_up_cryptos as tu')
            ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')
            ->select('tu.crypto_network', 'c.card_no', DB::raw("Date(tu.updated_at) as date, DATE_FORMAT(tu.updated_at, '%d %b %Y') as trans_date"), DB::raw("sum(tu.amount) as amount,sum(tu.amount_received) as amount_received,sum(tu.service_charges_value) as service_charges_value,SUM(tu.amount_received_usd) as amount_received_usd"), DB::raw('YEAR(tu.updated_at) year, MONTH(tu.updated_at) month, WEEK(tu.updated_at) week'), "tu.sending_wallet_address", "tu.transaction_hash")
            ->where('tu.user_id', $user_id)
            ->where('tu.top_up_status', 'Completed')
        // ->whereBetween('tu.updated_at', [$from_date, $to_date]);
            ->where(DB::raw('Date(tu.updated_at) '), '>=', $from_date)->where(DB::raw('Date(tu.updated_at) '), '<=', $to_date);
        if ($card_id != 'all') {
            $query->where('tu.card_id', $card_id);
        }
        if ($filter_by && $amount) {
            $query->where('tu.amount', $filter_by, $amount);
        }
        if ($report_by == 'weekly') {
            $query->groupby('week');
        } elseif ($report_by == 'monthly') {
            $query->groupby('month');
        } elseif ($report_by == 'annually') {
            $query->groupby('year');
        } else {
            $query->groupby('tu.id');
        }
        // echo $query->toSQL();exit;
        $data = $query->get();
        $result = array();
        $exchangeRate = Exchangerate::skip(1)->take(1)->get()->first()->hkdvalue;
        foreach ($data as $key => $val) {
            $result[$key] = $val;
            //$result[$key]->card_no = $val->card_no;
            $result[$key]->amount = strval(round($val->amount, 2));
            $result[$key]->service_charges_value = strval(round($val->service_charges_value, 2));
            $result[$key]->amount_received = strval(round($val->amount_received, 2));
            $result[$key]->amount_received_hkd = strval(round($val->amount_received_usd * $exchangeRate, 2));
            if ($report_by == 'weekly') {
                $result[$key]->trans_date = $this->getStartAndEndDate($val->year, $val->week);
            } elseif ($report_by == 'monthly') {
                $result[$key]->trans_date = date("M Y", strtotime($val->date));
            } elseif ($report_by == 'annually') {
                $result[$key]->trans_date = date("Y", strtotime($val->date));
            }
            unset($result[$key]->date);
            unset($result[$key]->week);
            unset($result[$key]->month);
            unset($result[$key]->year);
        }
        return response()->json(
            [
                'success' => 1,
                'message' => $query->toSQL(),
                'response' => $result,
            ],
            $this->successStatus
        );
    }

    public function get_transfer_report(Request $request)
    {
        $user_id = (Auth::User()->user_type != 'super-admin') ? Auth::User()->id : $request->user_id;
        $user_type = Auth::User()->user_type;
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));
        $card_id = $request->card_id;
        return '';
    }

    public function getStartAndEndDate($year, $week)
    {
        return (
            (new DateTime())->setISODate($year, $week)->format('d M Y') . ' - ' . //start date
            (new DateTime())->setISODate($year, $week, 7)->format('d M Y') //end date
        );
    }

    public function arrange_filters_data(Request $request, $api_data)
    {
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));
        $card_id = $request->card_id;
        $report_by = $request->report_by;
        $filter_by = $request->filter_by;
        $amount = $request->amount;
        $search = $request->search;
        $result_data = array();
        $arr = array();
        $currentYear = date("Y");
        $currentMonth = date("m");
        $currentWeek = date("W");
        foreach ($api_data as $key => $val) {
            $weekOfYear = date("W", strtotime($val->transDate));
            $monthOfYear = date("m", strtotime($val->transDate));
            $year = date("Y", strtotime($val->transDate));
            if ($report_by && (($report_by == 'weekly' && $weekOfYear == $currentWeek) || ($report_by == 'monthly' && $monthOfYear == $currentMonth) || ($report_by == 'yearly' && $currentYear == $year))) {
                continue;
            }
            $usdAmount = strval(round($val->billAmount * $this->exchangeRate, 2));
            $compare = '';
            /* if($filter_by=='>'){
            $compare = abs($val->billAmount) > $amount;
            }elseif($filter_by=='<'){
            $compare = abs($val->billAmount) < $amount;
            }else */
            if ($filter_by == '=' || $filter_by == '1') {
                $compare = abs($usdAmount) == $amount;
            } elseif ($filter_by == '<=' || $filter_by == '3') {
                $compare = abs($usdAmount) <= $amount;
            } elseif ($filter_by == '>=' || $filter_by == '2') {
                $compare = abs($usdAmount) >= $amount;
            }
            if (!$filter_by && !$report_by && !$search) {
                $result_data[$key] = json_decode(json_encode($val), true);
            } else {
                if ($report_by && $filter_by && $compare && $search && strpos(strtolower($val->merchantName), strtolower($search)) !== false) {
                    if ($report_by == 'weekly') {
                        $arr[$weekOfYear]['acctNumber'] = $val->acctNumber;
                        $arr[$weekOfYear]['billAmount'] += round($val->billAmount, 2);
                        $arr[$weekOfYear]['merchCode'] = $val->merchCode;
                        $arr[$weekOfYear]['merchantName'] = $val->merchantName;
                        $arr[$weekOfYear]['transDate'] = $val->transDate;
                        $arr[$weekOfYear]['transDescription'] = $val->transDescription;
                        $arr[$weekOfYear]['merchCode'] = $val->merchCode;
                        $arr[$weekOfYear]['transCurrency'] = $val->transCurrency;
                        $arr[$weekOfYear]['transAmount'] += round($val->transAmount, 2);
                        $arr[$weekOfYear]['refNumber'] = $val->refNumber;
                    }
                    if ($report_by == 'monthly') {
                        $arr[$monthOfYear]['acctNumber'] = $val->acctNumber;
                        $arr[$monthOfYear]['billAmount'] += round($val->billAmount, 2);
                        $arr[$monthOfYear]['merchCode'] = $val->merchCode;
                        $arr[$monthOfYear]['merchantName'] = $val->merchantName;
                        $arr[$monthOfYear]['transDate'] = $val->transDate;
                        $arr[$monthOfYear]['transDescription'] = $val->transDescription;
                        $arr[$monthOfYear]['merchCode'] = $val->merchCode;
                        $arr[$monthOfYear]['transCurrency'] = $val->transCurrency;
                        $arr[$monthOfYear]['transAmount'] += round($val->transAmount, 2);
                        $arr[$monthOfYear]['refNumber'] = $val->refNumber;
                    }
                    if ($report_by == 'annually') {
                        $arr[$year]['acctNumber'] = $val->acctNumber;
                        $arr[$year]['billAmount'] += round($val->billAmount, 2);
                        $arr[$year]['merchCode'] = $val->merchCode;
                        $arr[$year]['merchantName'] = $val->merchantName;
                        $arr[$year]['transDate'] = $val->transDate;
                        $arr[$year]['transDescription'] = $val->transDescription;
                        $arr[$year]['merchCode'] = $val->merchCode;
                        $arr[$year]['transCurrency'] = $val->transCurrency;
                        $arr[$year]['transAmount'] += round($val->transAmount, 2);
                        $arr[$year]['refNumber'] = $val->refNumber;
                    }
                } elseif ($report_by && $filter_by && $compare && !$search) {
                    if ($report_by == 'weekly') {
                        $arr[$weekOfYear]['acctNumber'] = $val->acctNumber;
                        $arr[$weekOfYear]['billAmount'] += round($val->billAmount, 2);
                        $arr[$weekOfYear]['merchCode'] = $val->merchCode;
                        $arr[$weekOfYear]['merchantName'] = $val->merchantName;
                        $arr[$weekOfYear]['transDate'] = $val->transDate;
                        $arr[$weekOfYear]['transDescription'] = $val->transDescription;
                        $arr[$weekOfYear]['merchCode'] = $val->merchCode;
                        $arr[$weekOfYear]['transCurrency'] = $val->transCurrency;
                        $arr[$weekOfYear]['transAmount'] += round($val->transAmount, 2);
                        $arr[$weekOfYear]['refNumber'] = $val->refNumber;
                    }
                    if ($report_by == 'monthly') {
                        $arr[$monthOfYear]['acctNumber'] = $val->acctNumber;
                        $arr[$monthOfYear]['billAmount'] += round($val->billAmount, 2);
                        $arr[$monthOfYear]['merchCode'] = $val->merchCode;
                        $arr[$monthOfYear]['merchantName'] = $val->merchantName;
                        $arr[$monthOfYear]['transDate'] = $val->transDate;
                        $arr[$monthOfYear]['transDescription'] = $val->transDescription;
                        $arr[$monthOfYear]['merchCode'] = $val->merchCode;
                        $arr[$monthOfYear]['transCurrency'] = $val->transCurrency;
                        $arr[$monthOfYear]['transAmount'] += round($val->transAmount, 2);
                        $arr[$monthOfYear]['refNumber'] = $val->refNumber;
                    }
                    if ($report_by == 'annually') {
                        $arr[$year]['acctNumber'] = $val->acctNumber;
                        $arr[$year]['billAmount'] += round($val->billAmount, 2);
                        $arr[$year]['merchCode'] = $val->merchCode;
                        $arr[$year]['merchantName'] = $val->merchantName;
                        $arr[$year]['transDate'] = $val->transDate;
                        $arr[$year]['transDescription'] = $val->transDescription;
                        $arr[$year]['merchCode'] = $val->merchCode;
                        $arr[$year]['transCurrency'] = $val->transCurrency;
                        $arr[$year]['transAmount'] += round($val->transAmount, 2);
                        $arr[$year]['refNumber'] = $val->refNumber;
                    }
                } elseif ($report_by && !$filter_by && $search && strpos(strtolower($val->merchantName), strtolower($search)) !== false) {
                    if ($report_by == 'weekly') {
                        $arr[$weekOfYear]['acctNumber'] = $val->acctNumber;
                        $arr[$weekOfYear]['billAmount'] += round($val->billAmount, 2);
                        $arr[$weekOfYear]['merchCode'] = $val->merchCode;
                        $arr[$weekOfYear]['merchantName'] = $val->merchantName;
                        $arr[$weekOfYear]['transDate'] = $val->transDate;
                        $arr[$weekOfYear]['transDescription'] = $val->transDescription;
                        $arr[$weekOfYear]['merchCode'] = $val->merchCode;
                        $arr[$weekOfYear]['transCurrency'] = $val->transCurrency;
                        $arr[$weekOfYear]['transAmount'] += round($val->transAmount, 2);
                        $arr[$weekOfYear]['refNumber'] = $val->refNumber;
                    }
                    if ($report_by == 'monthly') {
                        $arr[$monthOfYear]['acctNumber'] = $val->acctNumber;
                        $arr[$monthOfYear]['billAmount'] += round($val->billAmount, 2);
                        $arr[$monthOfYear]['merchCode'] = $val->merchCode;
                        $arr[$monthOfYear]['merchantName'] = $val->merchantName;
                        $arr[$monthOfYear]['transDate'] = $val->transDate;
                        $arr[$monthOfYear]['transDescription'] = $val->transDescription;
                        $arr[$monthOfYear]['merchCode'] = $val->merchCode;
                        $arr[$monthOfYear]['transCurrency'] = $val->transCurrency;
                        $arr[$monthOfYear]['transAmount'] += round($val->transAmount, 2);
                        $arr[$monthOfYear]['refNumber'] = $val->refNumber;
                    }
                    if ($report_by == 'annually') {
                        $arr[$year]['acctNumber'] = $val->acctNumber;
                        $arr[$year]['billAmount'] += round($val->billAmount, 2);
                        $arr[$year]['merchCode'] = $val->merchCode;
                        $arr[$year]['merchantName'] = $val->merchantName;
                        $arr[$year]['transDate'] = $val->transDate;
                        $arr[$year]['transDescription'] = $val->transDescription;
                        $arr[$year]['merchCode'] = $val->merchCode;
                        $arr[$year]['transCurrency'] = $val->transCurrency;
                        $arr[$year]['transAmount'] += round($val->transAmount, 2);
                        $arr[$year]['refNumber'] = $val->refNumber;
                    }
                } elseif (!$report_by && $filter_by && $compare && $search && strpos(strtolower($val->merchantName), strtolower($search)) !== false) {
                    $result_data[$key] = json_decode(json_encode($val), true);
                } elseif (!$report_by && !$filter_by && $search && strpos(strtolower($val->merchantName), strtolower($search)) !== false) {
                    $result_data[$key] = json_decode(json_encode($val), true);
                } elseif (!$report_by && $filter_by && $compare && !$search) {
                    $result_data[$key] = json_decode(json_encode($val), true);
                } elseif ($report_by && !$filter_by && !$search) {
                    if ($report_by == 'weekly') {
                        $arr[$weekOfYear]['acctNumber'] = $val->acctNumber;
                        $arr[$weekOfYear]['billAmount'] += round($val->billAmount, 2);
                        $arr[$weekOfYear]['merchCode'] = $val->merchCode;
                        $arr[$weekOfYear]['merchantName'] = $val->merchantName;
                        $arr[$weekOfYear]['transDate'] = $val->transDate;
                        $arr[$weekOfYear]['transDescription'] = $val->transDescription;
                        $arr[$weekOfYear]['merchCode'] = $val->merchCode;
                        $arr[$weekOfYear]['transCurrency'] = $val->transCurrency;
                        $arr[$weekOfYear]['transAmount'] += round($val->transAmount, 2);
                        $arr[$weekOfYear]['refNumber'] = $val->refNumber;
                    }
                    if ($report_by == 'monthly') {
                        $arr[$monthOfYear]['acctNumber'] = $val->acctNumber;
                        $arr[$monthOfYear]['billAmount'] += round($val->billAmount, 2);
                        $arr[$monthOfYear]['merchCode'] = $val->merchCode;
                        $arr[$monthOfYear]['merchantName'] = $val->merchantName;
                        $arr[$monthOfYear]['transDate'] = $val->transDate;
                        $arr[$monthOfYear]['transDescription'] = $val->transDescription;
                        $arr[$monthOfYear]['merchCode'] = $val->merchCode;
                        $arr[$monthOfYear]['transCurrency'] = $val->transCurrency;
                        $arr[$monthOfYear]['transAmount'] += round($val->transAmount, 2);
                        $arr[$monthOfYear]['refNumber'] = $val->refNumber;
                    }
                    if ($report_by == 'annually') {
                        $arr[$year]['acctNumber'] = $val->acctNumber;
                        $arr[$year]['billAmount'] += round($val->billAmount, 2);
                        $arr[$year]['merchCode'] = $val->merchCode;
                        $arr[$year]['merchantName'] = $val->merchantName;
                        $arr[$year]['transDate'] = $val->transDate;
                        $arr[$year]['transDescription'] = $val->transDescription;
                        $arr[$year]['merchCode'] = $val->merchCode;
                        $arr[$year]['transCurrency'] = $val->transCurrency;
                        $arr[$year]['transAmount'] += round($val->transAmount, 2);
                        $arr[$year]['refNumber'] = $val->refNumber;
                    }
                }
            }
        }
        //print_r($arr);exit;
        $data_arr = array();
        if (count($arr) > 0) {
            $i = 0;
            foreach ($arr as $k => $val) {
                $val['acctNumber'] = openssl_decrypt(hex2bin($val['acctNumber']), $this->encode, $this->key, OPENSSL_RAW_DATA);
                if (($report_by == 'annually')) {
                    $val['transDate'] = date('Y', strtotime($val['transDate']));
                } elseif (($report_by == 'monthly')) {
                    $val['transDate'] = date('M Y', strtotime($val['transDate']));
                } elseif (($report_by == 'weekly')) {
                    $weekOfYear = date("W", strtotime($val['transDate']));
                    $monthOfYear = date("m", strtotime($val['transDate']));
                    $year = date("Y", strtotime($val['transDate']));
                    $val['transDate'] = $this->getStartAndEndDate($year, $weekOfYear);
                } else {
                    $val['transDate'] = date('d M Y', strtotime($val['transDate']));
                }
                $val['billAmount'] = strval($val['billAmount']);
                $val['transAmount'] = strval(round($val['transAmount'], 2));
                $val['billAmountusd'] = strval(round($val['billAmount'] * $this->exchangeRate, 2));
                if ($request->report_type == 2) {
                    unset($val['merchCode']);
                    unset($val['transCurrency']);
                    unset($val['transAmount']);
                    unset($val['billCurrency']);
                    unset($val['transCode']);
                    unset($val['transDescription']);
                }
                $result_data[] = $val;
            }

        } else {
            foreach ($result_data as $key => $val) {
                $val['acctNumber'] = openssl_decrypt(hex2bin($val['acctNumber']), $this->encode, $this->key, OPENSSL_RAW_DATA);
                if (($report_by == 'annually')) {
                    $val['transDate'] = date('Y', strtotime($val['transDate']));
                } elseif (($report_by == 'monthly')) {
                    $val['transDate'] = date('M Y', strtotime($val['transDate']));
                } elseif (($report_by == 'weekly')) {
                    $weekOfYear = date("W", strtotime($val['transDate']));
                    $monthOfYear = date("m", strtotime($val['transDate']));
                    $year = date("Y", strtotime($val['transDate']));
                    $val['transDate'] = $this->getStartAndEndDate($year, $weekOfYear);
                } else {
                    $val['transDate'] = date('d M Y', strtotime($val['transDate']));
                }
                $val['billAmountusd'] = strval(round($val['billAmount'] * $this->exchangeRate, 2));
                if ($request->report_type == 2) {
                    unset($val['merchCode']);
                    unset($val['transCurrency']);
                    unset($val['transAmount']);
                    unset($val['billCurrency']);
                    unset($val['transCode']);
                    unset($val['transDescription']);
                }
                $data_arr[] = json_decode(json_encode($val), true);
            }
            $result_data = $data_arr;
        }
        return $result_data;
    }

    public function get_all_transaction_report(Request $request)
    {
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));
        $card_id = $request->card_id;
        $report_by = $request->report_by;
        $filter_by = $request->filter_by;
        $amount = $request->amount;
        $search = $request->search;
        $card_number = Cards::select(DB::raw("REPLACE(card_no,' ','') as card_no"))->where('id', $card_id)->get()->first()->card_no;
        //echo $card_number;
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($card_number, $this->encode, $this->key, OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number = bin2hex($encrypt); //'5db6c245c3df4b66add893f8039fd489';//bin2hex($encrypt);
        //echo '---'. $enc_card_number;exit;
        $url = 'http://45.125.9.56/cherrytech/queryTransaction';
        $payload = json_encode(array("cardNumber" => $enc_card_number, 'startDate' => $from_date, 'endDate' => $to_date));

        $result = json_decode($this->getApiResponse($url, $payload));
        //print_r($result->transactionDetails);exit;
        $result_data = array();
        // call function
        $result_data = $this->arrange_filters_data($request, $result->transactionDetails->transactionDetail);

        if ($result && $result->returnCode == 'VSC000') {
            return response()->json(['success' => 1, 'message' => "", 'response' => $result_data], $this->successStatus);exit;
        } else {
            $message = '';
            if ($result && $result->returnCode == 'VSC200') { // failed
                $message = 'Something went wrong.';
            }
            if ($result && $result->returnCode == 'VSC201') { // unkown exception
                $message = 'Something went wrong.';
            }
            if ($result && $result->returnCode == 'VSC202') { // server timeout
                $message = 'Server Time out.';
            }
            if ($result && $result->returnCode == 'VSC203') { // Card or pin verification failed
                $message = 'Card or Pin verification failed.';
            }
            if ($result && $result->returnCode == 'VSC204') { // No transaction found
                $message = 'No transaction found';
            }

            return response()->json(['success' => 0, 'message' => $message, 'response' => $result], $this->successStatus);
        }
    }

    public function get_spending_report(Request $request)
    {
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));
        $card_id = $request->card_id;
        $report_by = $request->report_by;
        $filter_by = $request->filter_by;
        $amount = $request->amount;
        $search = $request->search;
        $card_number = Cards::select(DB::raw("REPLACE(card_no,' ','') as card_no"))->where('id', $card_id)->get()->first()->card_no;
        //echo $card_number;exit;
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($card_number, $this->encode, $this->key, OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number = bin2hex($encrypt); //'5db6c245c3df4b66add893f8039fd489';//bin2hex($encrypt);
        //echo $enc_card_number;exit;
        $url = 'http://45.125.9.56/cherrytech/queryTransaction';
        $payload = json_encode(array("cardNumber" => $enc_card_number, 'startDate' => $from_date, 'endDate' => $to_date));

        $result = json_decode($this->getApiResponse($url, $payload));
        //print_r($result->transactionDetails);exit;
        // call function
        $api_data = array();
        foreach ($result->transactionDetails->transactionDetail as $key => $val) {
            if ($val->billAmount < 0) {
                $api_data[$key] = $val;
            }
        }
        $result_data = $this->arrange_filters_data($request, $api_data);

        if ($result && $result->returnCode == 'VSC000') {
            return response()->json(['success' => 1, 'message' => "", 'response' => $result_data], $this->successStatus);exit;
        } else {
            $message = '';
            if ($result && $result->returnCode == 'VSC200') { // failed
                $message = 'Something went wrong.';
            }
            if ($result && $result->returnCode == 'VSC201') { // unkown exception
                $message = 'Something went wrong.';
            }
            if ($result && $result->returnCode == 'VSC202') { // server timeout
                $message = 'Server Time out.';
            }
            if ($result && $result->returnCode == 'VSC203') { // Card or pin verification failed
                $message = 'Card or Pin verification failed.';
            }
            if ($result && $result->returnCode == 'VSC204') { // No transaction found
                $message = 'No transaction found';
            }

            return response()->json(['success' => 0, 'message' => $message, 'response' => $result], $this->successStatus);
        }
    }

    public function get_graphs_data($filter)
    {
        $user_id = Auth::User()->id;
        $user_type = Auth::User()->id;
        if ($filter == 'one_month') {
            $from_date = date("Y-m-01");
            $to_date = date("Y-m-t");
        } elseif ($filter == 'six_months') {
            $from_date = date("Y-m-01", strtotime("-6 month"));
            $to_date = date("Y-m-t");
        } elseif ($filter == 'one_year') {
            $from_date = date("Y-m-01", strtotime("-1 year"));
            $to_date = date("Y-m-t");
        }

        $query = DB::table('top_ups as tu')
            ->select('tu.id', DB::raw("date(tu.updated_at) as updated_at"), DB::raw("SUM(tu.amount) as amount"), DB::raw("date(tu.updated_at) as day"))
            ->where('tu.user_id', $user_id)
            ->where('tu.status', 'success');
        if ($filter != 'all') {
            //$query->whereBetween('tu.updated_at', [$from_date, $to_date]);
            $query->where(DB::raw('Date(tu.updated_at) '), '>=', $from_date)->where(DB::raw('Date(tu.updated_at) '), '<=', $to_date);
        }
        $topUp = $query->groupby('day')
            ->get();
        $dates = TopUp::select(DB::raw('MAX(date(updated_at)) as max_date'), DB::raw('MIN(date(updated_at)) as min_date'))->where('user_id', $user_id)->where('status', 'success')->get()->first();
        $top_up = [];
        $spendingAr = [];
        $spending = [];
        $transfer = [];
        if ($filter == 'all') {
            $from_date = $dates['min_date'];
            $to_date = $dates['max_date'];
        }
        $min_date = $from_date;
        while ($min_date <= $to_date) {
            $amount = 0;
            foreach ($topUp as $key => $val) {
                if ($min_date == $val->updated_at) {
                    $amount = $val->amount;
                };
            }
            $top_up[] = array('date' => ($min_date), 'amount' => $amount);
            //$spending[] = array('date'=>($min_date),'amount'=>0);
            $transfer[] = array('date' => ($min_date), 'amount' => 0);
            $min_date = date("Y-m-d", strtotime("+1 day " . $min_date));
        }
        /// get spendings data
        if ($filter == 'one_month') {
            $from_date = date("Y-m-01");
            $to_date = date("Y-m-t");
        } elseif ($filter == 'six_months') {
            $from_date = date("Y-m-01", strtotime("-6 month"));
            $to_date = date("Y-m-t");
        } else {
            $from_date = date("Y-m-01", strtotime("-11 months"));
            $to_date = date("Y-m-t");
        }

        $card_id = AssignedCards::select("card_id")->where('user_id', Auth::User()->id)->get()->first()->card_id;
        $request = new Request([
            'report_by' => '',
            'filter_by' => '',
            'amount' => '',
            'search' => '',
        ]);
        $card_number = Cards::select(DB::raw("REPLACE(card_no,' ','') as card_no"))->where('id', $card_id)->get()->first()->card_no;
        //echo $card_number;exit;
        error_reporting(E_ALL ^ E_NOTICE ^ E_WARNING);

        $encrypt = openssl_encrypt($card_number, $this->encode, $this->key, OPENSSL_RAW_DATA);
        //echo base64_encode($encrypt);
        $enc_card_number = bin2hex($encrypt); //'5db6c245c3df4b66add893f8039fd489';//bin2hex($encrypt);
        //echo $enc_card_number;exit;
        $url = 'http://45.125.9.56/cherrytech/queryTransaction';
        $payload = json_encode(array("cardNumber" => $enc_card_number, 'startDate' => $from_date, 'endDate' => $to_date));

        $result = json_decode($this->getApiResponse($url, $payload));
        //print_r($result->transactionDetails);exit;
        // call function
        $api_data = array();
        foreach ($result->transactionDetails->transactionDetail as $key => $val) {
            if ($val->billAmount < 0) {
                $api_data[$key] = $val;
            }
        }
        $result_data = $this->arrange_filters_data($request, $api_data);
        $data = (object) array();
        $data->top_up = $top_up;
        //$data->spending = $result_data;
        //$data->transfer = $transfer;
        foreach ($result_data as $k => $v) {
            $date = date("Y-m-d", strtotime($v['transDate']));
            $spendingAr[] = array('date' => ($date), 'amount' => abs($v['billAmountusd']));
        }
        $min_date = $from_date;
        while ($min_date <= $to_date) {
            $amount = 0;
            $key = array_search($min_date, array_column($spendingAr, 'date'));
            if ($key) {
                $amount = $spendingAr[$key]['amount'];
            }
            $spending[] = array('date' => ($min_date), 'amount' => $amount);
            $min_date = date("Y-m-d", strtotime("+1 day " . $min_date));
        }
        $data->spending = $spending;
        $data->start_date = date("d M Y", strtotime($from_date));
        return response()->json(
            [
                'success' => 1,
                'message' => "",
                'response' => $data,
            ],
            $this->successStatus
        );
    }

    public function export_excel(Request $request)
    {
        $reports = array();
        $data_type = (Auth::User()->user_type != 'super-admin') ? 'other' : 'admin';
        foreach ($request->reports as $key => $val) {
            $card = chunk_split($val['acctNumber'], 4, ' ');
            $val['acctNumber'] = $card;
            $reports[$key] = json_decode(json_encode($val), true);
        }
        $sm = $request->sm;
        if ($request->export_type == 'excel') {
            $data = [
                'reports' => $reports,
                'data_type' => $data_type,
                'sm' => $sm,
            ];
            return Excel::download(new ReportExport($data), 'reports.xlsx');
        } else {
            $pdf = PDF::loadView('pdf_report', compact('reports', 'data_type', 'sm'))->setPaper('a4', 'landscape');
            return $pdf->download('pdf_report.pdf');
        }
    }

    public function export_topUp(Request $request)
    {
        $topups = array();
        $data_type = 'topup';
        foreach ($request->reports as $key => $val) {
            $topups[$key] = json_decode(json_encode($val), true);
        }
        $sm = $request->sm;
        //print_r();exit;
        if ($request->export_type == 'excel') {
            $data = [
                'topups' => $topups,
                'data_type' => $data_type,
                'sm' => $sm,
            ];
            return Excel::download(new ReportExport($data), 'reports.xlsx');
        } else {
            $pdf = PDF::loadView('pdf_report', compact('topups', 'data_type', 'sm'))->setPaper('a4', 'landscape');
            return $pdf->download('pdf_report.pdf');
        }
    }

    public function export_cryptotopUp(Request $request)
    {
        $topups = array();
        $data_type = 'cryptotopup';
        foreach ($request->reports as $key => $val) {
            $topups[$key] = json_decode(json_encode($val), true);
        }
        $sm = $request->sm;
        //print_r();exit;
        if ($request->export_type == 'excel') {
            $data = [
                'topups' => $topups,
                'data_type' => $data_type,
                'sm' => $sm,
            ];
            return Excel::download(new ReportExport($data), 'reports.xlsx');
        } else {
            $pdf = PDF::loadView('pdf_report', compact('topups', 'data_type', 'sm'))->setPaper('a4', 'landscape');
            return $pdf->download('pdf_report.pdf');
        }
    }

    public function report_filter_data()
    {

        $user_id = Auth::User()->id;

        $cards = DB::table('assigned_cards as ac')
            ->leftJoin('cards as c', 'c.id', '=', 'ac.card_id')
            ->select('c.id', 'c.card_no')
            ->where('ac.user_id', $user_id)
            ->where('is_added_in_app', 1)
            ->get();

        $report_type = [
            ['id' => 1, 'title' => 'Top Up Transactions'],
            ['id' => 2, 'title' => 'Spending Transactions'],
        ];
        $filter_by_amount = [
            ['id' => 1, 'title' => 'Equal to'],
            ['id' => 2, 'title' => 'Greater than or equal to'],
            ['id' => 3, 'title' => 'Less than or equal to'],
        ];
        $response = ['report_type' => $report_type, 'cards' => $cards, 'filter_by_amount' => $filter_by_amount];
        return response()->json(
            [
                'success' => 1,
                'message' => "",
                'response' => $response,
            ],
            $this->successStatus
        );

    }

    public function get_app_reports(Request $request)
    {
        $report_type = $request->report_type;
        //Log::info('Report Post data.', json_decode(json_encode($request->input()), true));
        $data = '';
        $this->exchangeRate = Exchangerate::get()->first()->hkdvalue;
        if ($report_type == 1) {
            $data = $this->get_top_up_report($request);
        } elseif ($report_type == 2) {
            $data = $this->get_spending_report($request);
        }

        if ($data) {
            // Log::info('Report Response.', json_decode(json_encode($data), true));
            if ($report_type == 2) {
                return $data;
            } else {
                return $data;
                /* return response()->json(
            [
            'success' => 1,
            'message' => "",
            'response' => $data,
            ],
            $this->successStatus
            ); */
            }
        } else {
            return response()->json(['success' => 0, 'message' => "No Report found.", 'response' => ''], $this->successStatus);
        }

    }

    public function get_summary_reports(Request $request)
    {
        $report_type = $request->report_type;
        $data = '';
        if ($report_type == 'topup') {
            $data = $this->summary_top_up_report($request);
        } elseif ($report_type == 'cryptotopup') {
            $data = $this->summary_crypto_top_up_report($request);
        } elseif ($report_type == 'all') {
            $data = $this->summary_crypto_fiat_top_up_report($request);
        }

        if ($data) {
            return $data;
        } else {
            return response()->json(['success' => 0, 'message' => "No Report found.", 'response' => ''], $this->successStatus);
        }
    }

    public function summary_top_up_report(Request $request)
    {
        $user_type = Auth::User()->user_type;
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));
        $report_by = $request->report_by;

        $query = DB::table('top_ups as tu')
            ->Join('users as u', 'u.id', '=', 'tu.user_id')
            ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')
        //->leftJoin('pending_top_ups as pt', 'c.id', '=', 'tu.card_id')
            ->select(DB::raw("Date(tu.updated_at) as date, DATE_FORMAT(tu.updated_at, '%d %b %Y') as trans_date"), DB::raw("sum(tu.amount) as amount,sum(tu.service_charges_value) as service_charges_value"), DB::raw('YEAR(tu.updated_at) year, MONTH(tu.updated_at) month, WEEK(tu.updated_at) week'))
            ->where('tu.status', 'success');
        if ($report_by == 'monthly') {
            $query->groupby('month', 'year');
        } elseif ($report_by == 'annually') {
            $query->groupby('year');
        } else {
            //$query->whereBetween('tu.updated_at', [$from_date, $to_date]);
            $query->where(DB::raw('Date(tu.updated_at) '), '>=', $from_date)->where(DB::raw('Date(tu.updated_at) '), '<=', $to_date);
            $query->groupby('date');
        }
        $query->orderby('date', 'desc');
        $data = $query->get();
        $pending_topups = array();
        /* Pending Top Ups */
        /* if (Auth::User()->user_type == 'super-admin') {
        $query1 = DB::table('pending_top_ups as tu')
        ->select(DB::raw("Date(tu.created_at) as date, DATE_FORMAT(tu.created_at, '%d %b %Y') as trans_date"), DB::raw("sum(tu.amount) as amount"), DB::raw('YEAR(tu.created_at) year, MONTH(tu.created_at) month, WEEK(tu.created_at) week'))
        ->where('tu.is_visible', 1);

        if ($report_by == 'weekly') {
        $query1->groupby('week');
        } elseif ($report_by == 'monthly') {
        $query1->groupby('month');
        } elseif ($report_by == 'annually') {
        $query1->groupby('year');
        } else {
        $query1->where(DB::raw('Date(tu.created_at) '), '>=', $from_date)->where(DB::raw('Date(tu.created_at) '), '<=', $to_date);
        $query1->groupby('date');
        }
        $query1->orderby('date', 'desc');
        $pending_topups = $query1->get();
        } */
        $result = array();
        foreach ($data as $key => $val) {
            $result[$key] = $val;
            $result[$key]->amount = strval(round($val->amount, 2));
            $result[$key]->service_charges_value = strval(round($val->service_charges_value, 2));
            if ($report_by == 'weekly') {
                $result[$key]->trans_date = $this->getStartAndEndDate($val->year, $val->week);
            } elseif ($report_by == 'monthly') {
                $result[$key]->trans_date = date("M Y", strtotime($val->date));
            } elseif ($report_by == 'annually') {
                $result[$key]->trans_date = date("Y", strtotime($val->date));
            }
            unset($result[$key]->date);
            unset($result[$key]->week);
            unset($result[$key]->month);
            unset($result[$key]->year);
        }
        /* foreach ($pending_topups as $key => $val) {
        array_push($result, $val);
        } */
        /* if (Auth::User()->user_type == 'super-admin') {
        foreach ($pending_topups as $key => $val) {
        //$result[$key] = $val;
        if ($report_by == 'monthly') {
        $val->trans_date = date("M Y", strtotime($val->date));
        //$val->col = date("Y-m", strtotime($val->date));
        $exist_key = array_search($val->trans_date, array_column($result, 'trans_date'));
        } elseif ($report_by == 'annually') {
        $val->trans_date = date("Y", strtotime($val->date));
        //$val->col = date("Y", strtotime($val->date));
        $exist_key = array_search($val->trans_date, array_column($result, 'trans_date'));
        } else {
        //$val->col = date("Y-m-d", strtotime($val->date));
        $exist_key = array_search($val->trans_date, array_column($result, 'trans_date'));
        }
        if ($exist_key !== false) {
        $result[$exist_key]->amount = $result[$exist_key]->amount + strval(round($val->amount, 2));
        // $result[$exist_key]->service_charges_value = strval(round($result[$exist_key]->service_charges_value + strval(round($val->service_charges_value * $rate, 2)), 2));
        } else {
        $val->amount = round($val->amount, 2);
        $val->service_charges_value = 0;
        unset($val->date);
        unset($val->week);
        unset($val->month);
        unset($val->year);
        array_push($result, $val);
        }
        }
        } */
        //return $data;
        return response()->json(
            [
                'success' => 1,
                'message' => "",
                'response' => $result,
            ],
            $this->successStatus
        );
    }

    public function summary_crypto_top_up_report(Request $request)
    {

        $user_type = Auth::User()->user_type;
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));
        $report_by = $request->report_by;

        $query = DB::table('top_up_cryptos as tu')
            ->Join('users as u', 'u.id', '=', 'tu.user_id')
            ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')
            ->select(DB::raw("Date(tu.sgt_time) as date, DATE_FORMAT(tu.sgt_time, '%d %b %Y') as trans_date"), DB::raw("sum(tu.amount) as amount,sum(tu.service_charges_value) as service_charges_value"), DB::raw('YEAR(tu.sgt_time) year, MONTH(tu.sgt_time) month, WEEK(tu.sgt_time) week'))
            ->where('tu.top_up_status', 'Completed');
        // ->whereBetween('tu.updated_at', [$from_date, $to_date]);
        if ($report_by == 'monthly') {
            $query->groupby('month', 'year');
        } elseif ($report_by == 'annually') {
            $query->groupby('year');
        } else {
            $query->where(DB::raw('Date(tu.sgt_time) '), '>=', $from_date)->where(DB::raw('Date(tu.sgt_time) '), '<=', $to_date);
            $query->groupby('date');
        }
        // echo $query->toSQL();exit;
        $query->orderby('date', 'desc');
        $data = $query->get();
        $result = array();
        $exchangeRate = Exchangerate::skip(1)->take(1)->get()->first()->hkdvalue;
        $rate = Exchangerate::skip(2)->take(1)->get()->first()->hkdvalue;
        foreach ($data as $key => $val) {
            $result[$key] = $val;
            $result[$key]->amount = strval(round($val->amount, 2));
            $result[$key]->amount_usd = strval(round($val->amount * $rate, 2));
            $result[$key]->service_charges_value = strval(round($val->service_charges_value, 2));
            $result[$key]->service_charges_value_usd = strval(round($val->service_charges_value * $rate, 2));
            if ($report_by == 'weekly') {
                $result[$key]->trans_date = $this->getStartAndEndDate($val->year, $val->week);
            } elseif ($report_by == 'monthly') {
                $result[$key]->trans_date = date("M Y", strtotime($val->date));
            } elseif ($report_by == 'annually') {
                $result[$key]->trans_date = date("Y", strtotime($val->date));
            }
            unset($result[$key]->date);
            unset($result[$key]->week);
            unset($result[$key]->month);
            unset($result[$key]->year);
        }
        return response()->json(
            [
                'success' => 1,
                'message' => $rate,
                'response' => $result,
            ],
            $this->successStatus
        );
    }

    public function summary_crypto_fiat_top_up_report(Request $request)
    {
        $user_type = Auth::User()->user_type;
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));
        $report_by = $request->report_by;

        $query = DB::table('top_ups as tu')
            ->Join('users as u', 'u.id', '=', 'tu.user_id')
            ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')
            ->select(DB::raw("Date(tu.updated_at) as date, DATE_FORMAT(tu.updated_at, '%d %b %Y') as trans_date"), DB::raw("sum(tu.amount) as amount,sum(tu.service_charges_value) as service_charges_value"), DB::raw('YEAR(tu.updated_at) year, MONTH(tu.updated_at) month, WEEK(tu.updated_at) week'))
            ->where('tu.status', 'success');
        if ($report_by == 'monthly') {
            $query->groupby('month', 'year');
        } elseif ($report_by == 'annually') {
            $query->groupby('year');
        } else {
            //$query->whereBetween('tu.updated_at', [$from_date, $to_date]);
            $query->where(DB::raw('Date(tu.updated_at) '), '>=', $from_date)->where(DB::raw('Date(tu.updated_at) '), '<=', $to_date);
            $query->groupby('date');
        }
        $query->orderby('date', 'desc');
        $data = $query->get();
        $result = array();
        foreach ($data as $key => $val) {
            $result[$key] = $val;
            $result[$key]->amount = strval(round($val->amount, 2));
            $result[$key]->service_charges_value = strval(round($val->service_charges_value, 2));
            if ($report_by == 'monthly') {
                $result[$key]->trans_date = date("M Y", strtotime($val->date));
                $result[$key]->col = date("Y-m", strtotime($val->date));
            } elseif ($report_by == 'annually') {
                $result[$key]->trans_date = date("Y", strtotime($val->date));
                $result[$key]->col = date("Y", strtotime($val->date));
            } else {
                $result[$key]->col = date("Y-m-d", strtotime($val->date));
            }
            unset($result[$key]->date);
            unset($result[$key]->week);
            unset($result[$key]->month);
            unset($result[$key]->year);
        }
        /* crypto data */
        $query1 = DB::table('top_up_cryptos as tu')
            ->Join('users as u', 'u.id', '=', 'tu.user_id')
            ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')
            ->select(DB::raw("Date(tu.sgt_time) as date, DATE_FORMAT(tu.sgt_time, '%d %b %Y') as trans_date"), DB::raw("sum(tu.amount) as amount,sum(tu.service_charges_value) as service_charges_value"), DB::raw('YEAR(tu.sgt_time) year, MONTH(tu.sgt_time) month, WEEK(tu.sgt_time) week'))
            ->where('tu.top_up_status', 'Completed');
        if ($report_by == 'monthly') {
            $query1->groupby('month', 'year');
        } elseif ($report_by == 'annually') {
            $query1->groupby('year');
        } else {
            $query1->where(DB::raw('Date(tu.sgt_time) '), '>=', $from_date)->where(DB::raw('Date(tu.sgt_time) '), '<=', $to_date);
            $query1->groupby('date');
        }

        $query1->orderby('date', 'desc');
        $data1 = $query1->get();
        $result1 = array();
        $exchangeRate = Exchangerate::skip(1)->take(1)->get()->first()->hkdvalue;
        $rate = Exchangerate::skip(2)->take(1)->get()->first()->hkdvalue;
        foreach ($data1 as $key => $val) {
            $result1[$key] = $val;
            if ($report_by == 'monthly') {
                $val->trans_date = date("M Y", strtotime($val->date));
                $val->col = date("Y-m", strtotime($val->date));
                $exist_key = array_search($val->trans_date, array_column($result, 'trans_date'));
            } elseif ($report_by == 'annually') {
                $val->trans_date = date("Y", strtotime($val->date));
                $val->col = date("Y", strtotime($val->date));
                $exist_key = array_search($val->trans_date, array_column($result, 'trans_date'));
            } else {
                $val->col = date("Y-m-d", strtotime($val->date));
                $exist_key = array_search($val->date, array_column($result, 'date'));
            }
            if ($exist_key !== false) {
                $result[$exist_key]->amount = $result[$exist_key]->amount + strval(round($val->amount * $rate, 2));
                $result[$exist_key]->service_charges_value = strval(round($result[$exist_key]->service_charges_value + strval(round($val->service_charges_value * $rate, 2)), 2));
            } else {
                $val->amount = strval(round($val->amount * $rate, 2));
                $val->service_charges_value = strval(round($val->service_charges_value * $rate, 2));
                if ($report_by == 'weekly') {
                    $val->trans_date = $this->getStartAndEndDate($val->year, $val->week);
                }
                unset($val->date);
                unset($val->week);
                unset($val->month);
                unset($val->year);
                array_push($result, $val);
            }
        }

        $keys = array_column($result, 'col');
        array_multisort($keys, SORT_DESC, $result);
        //var_dump($new);
        return response()->json(
            [
                'success' => 1,
                'message' => '',
                'response' => $result,
            ],
            $this->successStatus
        );
    }

    public function export_summary_report(Request $request)
    {
        $reports = array();
        if ($request->report_type == 'topup') {
            $data_type = 'topup_summary';
        }
        if ($request->report_type == 'cryptotopup') {
            $data_type = 'crypto_summary';
        }
        if ($request->report_type == 'all') {
            $data_type = 'all_summary';
        }
        foreach ($request->reports as $key => $val) {
            $reports[$key] = json_decode(json_encode($val), true);
        }
        $sm = $request->sm;
        if ($request->export_type == 'excel') {
            $data = [
                'data' => $reports,
                'data_type' => $data_type,
                'sm' => $sm,
            ];
            return Excel::download(new ReportExport($data), 'reports.xlsx');
        } else {
            $pdf = PDF::loadView('pdf_report', compact('reports', 'data_type', 'sm'))->setPaper('a4', 'landscape');
            return $pdf->download('pdf_report.pdf');
        }
    }

    public function pending_topUp_report(Request $request)
    {
        $user_type = Auth::User()->user_type;
        $company_id = Auth::User()->id;
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));
        $report_by = $request->report_by;

        $query = DB::table('pending_top_ups as tu')
            ->select(DB::raw("Date(tu.created_at) as date, DATE_FORMAT(tu.created_at, '%d %b %Y') as trans_date"), DB::raw("sum(tu.amount) as amount"), DB::raw('YEAR(tu.created_at) year, MONTH(tu.created_at) month, WEEK(tu.created_at) week'))
            ->where('tu.company_id', $company_id)
            ->where('tu.is_visible', 1)
        ;

        if ($report_by == 'weekly') {
            $query->groupby('week');
        } elseif ($report_by == 'monthly') {
            $query->groupby('month');
        } elseif ($report_by == 'annually') {
            $query->groupby('year');
        } else {
            $query->where(DB::raw('Date(tu.created_at) '), '>=', $from_date)->where(DB::raw('Date(tu.created_at) '), '<=', $to_date);
            $query->groupby('date');
        }
        $query->orderby('date', 'desc');
        $pending_topups = $query->get();

        $result = array();
        foreach ($pending_topups as $key => $val) {
            $result[$key] = $val;
            $result[$key]->amount = strval(round($val->amount, 2));
            if ($report_by == 'weekly') {
                $result[$key]->trans_date = $this->getStartAndEndDate($val->year, $val->week);
            } elseif ($report_by == 'monthly') {
                $result[$key]->trans_date = date("M Y", strtotime($val->date));
            } elseif ($report_by == 'annually') {
                $result[$key]->trans_date = date("Y", strtotime($val->date));
            }
            unset($result[$key]->date);
            unset($result[$key]->week);
            unset($result[$key]->month);
            unset($result[$key]->year);
        }

        //return $data;
        return response()->json(
            [
                'success' => 1,
                'message' => "",
                'response' => $result,
            ],
            $this->successStatus
        );
    }

    public function export_pending_topUp(Request $request)
    {
        $topups = array();
        $data_type = 'pendin_topup';
        foreach ($request->reports as $key => $val) {
            $topups[$key] = json_decode(json_encode($val), true);
        }
        $sm = $request->sm;
        //print_r();exit;
        if ($request->export_type == 'excel') {
            $data = [
                'topups' => $topups,
                'data_type' => $data_type,
                'sm' => $sm,
            ];
            return Excel::download(new ReportExport($data), 'reports.xlsx');
        } else {
            $pdf = PDF::loadView('pdf_report', compact('topups', 'data_type', 'sm')); //->setPaper('a4', 'landscape')
            return $pdf->download('pdf_report.pdf');
        }
    }

    public function get_company_top_up_report(Request $request)
    {
        $user_id = Auth::User()->id;
        $user_type = Auth::User()->user_type;
        $from_date = date("Y-m-d", strtotime($request->from_date));
        $to_date = date("Y-m-d", strtotime($request->to_date));
        $report_by = $request->report_by;

        $query = DB::table('top_ups as tu')
            ->leftJoin('cards as c', 'c.id', '=', 'tu.card_id')
            ->leftJoin('company_staffs as cs', 'cs.user_id', '=', 'tu.user_id')
            ->select('c.card_no', DB::raw("Date(tu.updated_at) as date, DATE_FORMAT(tu.updated_at, '%d %b %Y') as trans_date"), DB::raw("sum(tu.amount) as amount,sum(tu.amount_received) as amount_received,sum(tu.service_charges_value) as service_charges_value"), DB::raw('YEAR(tu.updated_at) year, MONTH(tu.updated_at) month, WEEK(tu.updated_at) week'))
            ->where('cs.company_id', $user_id)
            ->where('tu.status', 'success');
        if ($report_by == 'monthly') {
            $query->groupby('month');
        } elseif ($report_by == 'annually') {
            $query->groupby('year');
        } else {
            $query->where(DB::raw('Date(tu.updated_at) '), '>=', $from_date)->where(DB::raw('Date(tu.updated_at) '), '<=', $to_date);
            $query->groupby('date');
        }
        $data = $query->get();
        $result = array();
        foreach ($data as $key => $val) {
            $result[$key] = $val;
            //$result[$key]->card_no = $val->card_no;
            $result[$key]->amount = strval(round($val->amount, 2));
            $result[$key]->service_charges_value = strval(round($val->service_charges_value, 2));
            $result[$key]->amount_received = strval(round($val->amount_received, 2));
            //$result[$key]->amounthkd = strval(round($val->amount / $this->exchangeRate,2));
            //$result[$key]->amount_received_hkd = strval(round($val->amount_received / $this->exchangeRate,2));
            //$result[$key]->service_charges_value_hkd = strval(round($result[$key]->amounthkd - $result[$key]->amount_received_hkd,2));
            if ($report_by == 'weekly') {
                $result[$key]->trans_date = $this->getStartAndEndDate($val->year, $val->week);
            } elseif ($report_by == 'monthly') {
                $result[$key]->trans_date = date("M Y", strtotime($val->date));
            } elseif ($report_by == 'annually') {
                $result[$key]->trans_date = date("Y", strtotime($val->date));
            }
            unset($result[$key]->date);
            unset($result[$key]->week);
            unset($result[$key]->month);
            unset($result[$key]->year);
        }
        //return $data;
        return response()->json(
            [
                'success' => 1,
                'message' => "",
                'response' => $result,
            ],
            $this->successStatus
        );
    }

}
