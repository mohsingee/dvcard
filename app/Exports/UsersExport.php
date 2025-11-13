<?php

namespace App\Exports;

use App\Userinformation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection,WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Userinformation::all();
    }
    
    public function headings(): array
    {
        return [
            'Sr.no',
            'User Id',
            'First Name',
            'Last Name',
            'Profession	',
            'Company Name',
            'Email',
            'Contact',
            'Whatapp Contact',
            'Website Url',
            'Address',
            'Skype Link',
            'Facebook Link',
            'Image',
            'Logo',
            'Theme',
            'Description',
            'Coupon Code',
            'Coupon Per',
            'Payment Amount',
            'Payment Status',
            'Total Amount',
            'Payment Date',
            'Transaction Id',
            'Payment Id',
            'Is Active',
            
        // etc


        ];
    }
}
