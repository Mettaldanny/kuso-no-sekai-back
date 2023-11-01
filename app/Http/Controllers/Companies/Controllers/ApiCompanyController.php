<?php

namespace App\Http\Controllers\Companies\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Companies\Controllers\CreateCompanyController;
use App\Http\Controllers\Companies\Controllers\UpdateCompanyController;
use App\Http\Controllers\Companies\Applications\GetCompany;

class ApiCompanyController extends Controller
{
    public function index()
    {
        //
    }

    public function store(Request $request)
    {
        $company = new CreateCompanyController();
        return $company->store($request);
    }

    public function show(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        $company = new UpdateCompanyController();
        return $company->update($id, $request);
    }

    public function destroy(string $id)
    {
        //
    }
}
