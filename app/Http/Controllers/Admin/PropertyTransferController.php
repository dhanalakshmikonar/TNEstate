<?php

namespace App\Http\Controllers\Admin;

use App\Support\PropertyTransfer;
use Illuminate\Http\Request;

class PropertyTransferController
{
    public function form()
    {
        return view('admin.property-transfer');
    }

    public function store(Request $request, PropertyTransfer $transfer)
    {
        $request->validate(['bundle' => ['required', 'file', 'max:32768']]);
        $result = $transfer->import($request->file('bundle'));

        return redirect()->route('admin.transfer.form')
            ->with('ok', "Imported {$result['added']} listings. Skipped {$result['skipped']} already imported.");
    }
}
