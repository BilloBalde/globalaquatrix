<?php

namespace App\Exports;

use App\Models\Virement;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class VirementsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Virement::with('user')->latest()->get();
    }
    
    public function headings(): array
    {
        return [
            'ID',
            'Utilisateur',
            'Montant (FG)',
            'Frais',
            'Taux',
            'Montant (USD)',
            'Statut',
            'Date de création'
        ];
    }
    
    public function map($virement): array
    {
        return [
            $virement->id,
            $virement->user->name ?? 'N/A',
            $virement->montantFG,
            $virement->frais,
            $virement->taux,
            $virement->montantUSD,
            $virement->status,
            $virement->created_at->format('d/m/Y H:i:s')
        ];
    }
}