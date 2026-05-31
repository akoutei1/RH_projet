<?php
namespace App\Services;

use App\Models\Departement;
use Illuminate\Pagination\LengthAwarePaginator;

class DepartementService
{
    public function getAllPaginated(): LengthAwarePaginator
    {
        return Departement::latest()->paginate(15);
    }

    public function createDepartement(array $data): Departement
    {
        return Departement::create($data);
    }

    public function getDepartementDetails(Departement $departement): array
    {
        return [
            'employees_count' => $departement->employees()->count(),
            'employees' => $departement->employees()->take(10)->get()
        ];
    }

    public function updateDepartement(Departement $departement, array $data): bool
    {
        return $departement->update($data);
    }

    public function deleteDepartement(Departement $departement): void
    {
        $departement->delete();
    }
}
