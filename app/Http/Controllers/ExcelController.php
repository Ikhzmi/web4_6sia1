<?php

namespace App\Http\Controllers;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ExcelController extends Controller
{
    public function export()
    {
        return Excel::download(new UsersExport, 'DATA_USER_' . time() . '.xlsx');
    }
}
