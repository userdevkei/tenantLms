<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromQuery, WithHeadings, WithMapping
{
    protected $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            trans('admin/main.id'),
            trans('admin/pages/users.full_name'),
            trans('admin/main.email'),
            trans('public.mobile'),
            trans('admin/pages/users.role_name'),
            trans('admin/pages/financial.income'),
            trans('admin/pages/users.status'),
            trans('admin/main.created_at'),
        ];
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->full_name,
            $user->email,
            $user->mobile,
            optional($user->role)->name,
            20, // Replace with actual income if available
            $user->status,
            dateTimeFormat($user->created_at, 'j M Y | H:i'),
        ];
    }
}
