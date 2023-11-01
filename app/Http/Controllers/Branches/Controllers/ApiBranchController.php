<?php

namespace App\Http\Controllers\Branches\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Branches\Controllers\CreateBranchController;
use App\Http\Controllers\Branches\Controllers\UpdateBranchController;
use App\Http\Controllers\Branches\Applications\GetBranch;

class ApiBranchController extends Controller
{
    public function index()
    {
        //
    }

    public function store(Request $request)
    {
        $branch = new CreateBranchController();
        return $branch->store($request);
    }

    public function show(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        $branch = new UpdateBranchController();
        return $branch->update($id, $request);
    }
}
