<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PackageController extends Controller
{
    public function aboutus()
    {
        return view('aboutus');
    }
    // CREATE
    public function create()
    {
        return view('createpackage');
    }
    public function createPost(Request $request)
    {

        // if (!$request->user()->can('admin')) {
        //     abort(403);
        // }
        $package = new Package;

        $package->type_package = $request->type_package;
        $package->received_in = $request->received_in;
        $package->processed_by_employee_id = $request->user()->id;
        $package->status_id = 1;
        $package->sender_first_name = $request->sender_first_name;
        $package->sender_last_name = $request->sender_last_name;
        $package->sender_phone_number = $request->sender_phone_number;
        $package->receipent_first_name = $request->receipent_first_name;
        $package->receipent_last_name = $request->receipent_last_name;
        $package->receipent_phone_number = $request->receipent_phone_number;
        $package->delivery_address = $request->delivery_address;
        $package->zip_code = $request->zip_code;
        $isOffice = $request->is_office_delivery_address;
        $isOffice = ('on' == $isOffice) ? 1 : 0;
        $package->is_office_delivery_address = $isOffice;
        $pricePackage = $request->price_package;
        $package->price_package = $pricePackage;
        $package->price_logistic_service = $this->setPriceLogisticService($pricePackage, $isOffice);

        $package->save();
        return back()->with('success', 'Package is intialized');
    }

    public function setPriceLogisticService($pricePackage, $isOffice)
    {
        if (0.00 == $pricePackage && true == $isOffice) {
            $logicticservice = 4.20;
        }elseif (0.00 == $pricePackage && false == $isOffice) {
            $logicticservice = 7.80;
        }elseif($isOffice){
            $logicticservice = (4.2 / 100) * $pricePackage;
        }elseif(!$isOffice){
            $logicticservice = (4.6 / 100) * $pricePackage;
        }
        return $logicticservice;
    }
    // READ
    public function showAllPackages()
    {
        $data = DB::connection("mysql")
        ->table('packages')
        ->join('status', 'packages.status_id', '=', 'status.id')
        ->join('users', 'packages.processed_by_employee_id', '=', 'users.id')
        ->select('packages.id','packages.created_at','packages.receipent_first_name',
        'packages.receipent_last_name','packages.sender_first_name','packages.sender_last_name', 'status.status_name')
        ->get();
        $result = json_decode($data, true);
        return view('showallpackages' , compact('result'));
    }


    public function showPackage($id)
    {
        $package = Package::find($id);
        // return $package;
        // Current Status of the Package
        $queryresult = DB::connection("mysql")
            ->table('packages')
            ->select('status.id','status.status_name', 'status.description_status')
            ->join('status', 'packages.status_id', '=', 'status.id')
            ->where(function ($queryresult) use ($id) {
                $queryresult->where('packages.id','=', $id );
            })
            ->get();
            $currentStatus = [];
            foreach ($queryresult as $queryrow) {
                $statusID = $queryrow->id;
                $currentStatus['name'] = $queryrow->status_name;
                $currentStatus['description'] = $queryrow->description_status;
            }
        return view('showpackage' , compact('package', 'currentStatus'));
    }

    //UPDATE
    // public function edit($id)
    // {
    //     $package = Package::findOrFail($id);
    //     return view('editpackage', compact('package'));
    // }

    public function edit($id)
    {
        $package = Package::findOrFail($id);

        // Current Status of the Package
        $queryresult = DB::connection("mysql")
            ->table('packages')
            ->select('status.id','status.status_name', 'status.description_status')
            ->join('status', 'packages.status_id', '=', 'status.id')
            ->where(function ($queryresult) use ($id) {
                $queryresult->where('packages.id','=', $id );
            })
            ->get();
        $currentStatus = [];
        foreach ($queryresult as $queryrow) {
            $statusID = $queryrow->id;
            $currentStatus['name'] = $queryrow->status_name;
            $currentStatus['description'] = $queryrow->description_status;
        }

        // Set available statuses
        if (1 == $statusID) {
            $queryresult = DB::connection("mysql")
            ->table('status')
            ->select('status.id', 'status.status_name')
            ->whereIn('id', [4,2])
            ->get();
        }elseif(2 == $statusID){
            $queryresult = DB::connection("mysql")
            ->table('status')
            ->select('status.id', 'status.status_name')
            ->whereIn('id', [3])
            ->get();
        }
        elseif(3== $statusID){
            $queryresult = DB::connection("mysql")
            ->table('status')
            ->select('status.id', 'status.status_name')
            ->whereIn('id', [5])
            ->get();
        }
        elseif(5== $statusID){
            $queryresult = DB::connection("mysql")
            ->table('status')
            ->select('status.id', 'status.status_name')
            ->whereIn('id', [4, 6])
            ->get();
        }
        foreach($queryresult as $queryrow){
            $availableStatus[$queryrow->id] = $queryrow->status_name;
        }
        // dd($availableStatus);

        return view('editpackage-sample', compact('package', 'currentStatus', 'availableStatus'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([

            'status_id' => 'required'
        ]);


        $package = Package::find($id);
        $package->status_id = $request->status_id;
        $statusid = $request->status_id;
        // dd($statusid);
        $package->update();

        return back()->with('success','Success Package was updated');
    }

    public function search()
    {
        $search_text = $_GET['query'];
        $package = Package::where('id', 'LIKE', '%' . $search_text . '%')->get();

        return view('search', compact('package'));

    }

    public function showMyPackages(Request $request)
    {
        $loggedUserPhoneNumber = $request->user()->phone_number;
        // dd($loggedUserPhoneNumber);
        $data = DB::connection("mysql")
        ->table('packages')
        ->join('status', 'packages.status_id', '=', 'status.id')
        ->join('users', 'packages.processed_by_employee_id', '=', 'users.id')
        ->select('packages.id','packages.created_at','packages.receipent_first_name','packages.receipent_phone_number', 'status.status_name')
        // ->where(function ($queryresult) use ($loggedUserPhoneNumber) {
        //     $queryresult->where('users.phone_number','=', $loggedUserPhoneNumber );
        // })
        ->where(function ($queryresult) use ($loggedUserPhoneNumber) {
            $queryresult->where('packages.receipent_phone_number','=', $loggedUserPhoneNumber )
            ->orWhere('packages.sender_phone_number','=', $loggedUserPhoneNumber );;
        })
        ->get();
        $result = json_decode($data, true);
        // dd($data);
        return view('showmypackages' , compact('result'));
    }
}
