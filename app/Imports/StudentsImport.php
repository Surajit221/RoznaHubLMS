<?php

namespace App\Imports;

use App\Models\HubUser;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Hash;
use Illuminate\Support\Facades\Auth;

class StudentsImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new HubUser([
            'name'     => $row['name'],
            'email'    => $row['email'],
            'phone'    => $row['phone'],
            'ins_id'    => Auth::user()->ins_id,
            'password' => password_hash($row['password'], PASSWORD_DEFAULT),
            'type'    => 1,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required',

             // Above is alias for as it always validates in batches
             '*.name' => 'required',

             'email' => 'required|email|unique:hub_users',

             // Above is alias for as it always validates in batches
             '*.email' => 'required|email|unique:hub_users',

             'password' => 'required',

             // Above is alias for as it always validates in batches
             '*.password' => 'required',

        ];
    }
}
