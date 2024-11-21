<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CompanyReport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $data;


    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return ['ID', 'Company Name', 'Form Of Investment', 'Permit No', 'Permit Date', 'Permit Type', 'Company Registration No', 'Investor Country', 'Location', 'Latitude', 'Longitude', 'Type Of Business', 'Proposal Employee(Local)', 'Proposal Employee(Foreign)', 'Brand Name', 'Proposal MMK(In Million)', 'Proposal USD(In Million)'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function map($profile): array
    {
        if ($profile->businesszone_id != null || $profile->township_id != null || $profile->district_id != null || $profile->region_id != null) {
            $location = $profile->land_plot_no . '/' . $profile->land_measure_no . '/' . ($profile->businesszone ? ($profile->businesszone->name == 'Other Zone' ? $profile->other_businesszone : $profile->businesszone->name_mm . '/')  : '') . $profile->village . '/' . $profile->townships->name_mm . '/' . $profile->districts->name_mm . '/' . $profile->region->name_mm;
        } else {
            $location = null;
        }

        if ($profile->form_of_invest_id != null ) {
            $investmentForm = $profile->form_of_invest->name;
        } else {
            $investmentForm = null;
        }

        if ($profile->country_id != null ) {
            $investorCountry = $profile->country->name;
        } else {
            $investorCountry = null;
        }

        $longitude = $profile->geolocation ? $profile->geolocation[0] : '-';
        $latitude = $profile->geolocation ? $profile->geolocation[1] : '-';

        $proposal_mmk = $profile->capitals && $profile->capitals->isNotEmpty()
        ? $profile->capitals->where('is_proposal', 1)->sum('amount_mmk')
        : '-';

        $proposal_usd = $profile->capitals && $profile->capitals->isNotEmpty()
            ? $profile->capitals->where('is_proposal', 1)->sum('amount')
            : '-';

        return [
            $profile->id,
            $profile->company_name,
            $investmentForm,
            $profile->permit_no,
            $profile->permit_date,
            $profile->permit_type?->name,
            $profile->company_reg_no,
            $investorCountry,
            $location,
            $longitude,
            $latitude,
            $profile->type_of_business,
            $profile->proposal_local,
            $profile->proposal_foreign,
            $profile->received_letter_brandname,
            $proposal_mmk,
            $proposal_usd,
        ];
    }
}
